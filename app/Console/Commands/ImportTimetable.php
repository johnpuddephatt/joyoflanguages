<?php

namespace App\Console\Commands;

use App\Models\Page;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ImportTimetable extends Command
{
    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timetable:import
                            {timetable : JSON of level => day => start times in Italian time, e.g. {"Level 1":{"Tuesday":["18:00"]}}}
                            {--page= : The id of the page to update, if more than one has a timetable}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Replace the classes in a page\'s Timetable block (the online school\'s events:export-timetable command writes this command for you)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $rows = $this->rows(json_decode($this->argument('timetable'), true));

        if (! $rows) {
            $this->error('That isn\'t a valid timetable, so nothing was changed. Check that the whole command was copied.');

            return self::FAILURE;
        }

        $page = $this->page();

        if (! $page) {
            return self::FAILURE;
        }

        // Edited as raw JSON, so every other block on the page is left exactly as it was.
        $content = json_decode($page->getRawOriginal('content'));
        $blocks = $this->timetableBlocks($content);
        $previous = $blocks->flatMap(fn (object $block) => $block->attributes->timetable ?? []);

        $blocks->each(function (object $block) use ($rows) {
            $block->attributes->timetable = $rows;
        });

        DB::table('pages')->where('id', $page->id)->update([
            'content' => json_encode($content),
            'updated_at' => now(),
        ]);

        $this->info("Updated the timetable on \"{$page->title}\" ({$page->url}): {$previous->count()} classes before, ".count($rows).' now.');

        if ($previous->isNotEmpty()) {
            $this->line('To put the old one back:');
            $this->newLine();
            $this->line("php artisan timetable:import --page={$page->id} '".$this->encode($previous)."'");
        }

        return self::SUCCESS;
    }

    /**
     * The timetable as rows of the block's "Timetable days" field, or null if any of it
     * isn't something the page could show.
     */
    private function rows(mixed $timetable): ?array
    {
        if (! is_array($timetable)) {
            return null;
        }

        $rows = [];

        foreach ($timetable as $level => $days) {
            foreach (is_array($days) ? $days : [null] as $day => $times) {
                if (! in_array($day, self::DAYS, true) || ! is_array($times)) {
                    return null;
                }

                foreach ($times as $time) {
                    if (! is_string($time) || ! preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) {
                        return null;
                    }

                    $rows[] = ['level' => (string) $level, 'day' => $day, 'start_time' => $time];
                }
            }
        }

        return $rows;
    }

    private function page(): ?Page
    {
        $pages = Page::withoutGlobalScopes()
            ->where('content', 'like', '%timetable%')
            ->when($this->option('page'), fn ($query, $id) => $query->where('id', $id))
            ->get()
            ->filter(fn (Page $page) => $this->timetableBlocks(json_decode($page->getRawOriginal('content')))->isNotEmpty());

        if ($pages->isEmpty()) {
            $this->error($this->option('page')
                ? "Page {$this->option('page')} doesn't have a Timetable block."
                : 'No page has a Timetable block. Add one in Nova first.');

            return null;
        }

        if ($pages->count() > 1) {
            $this->error('More than one page has a timetable, so nothing was changed. Run this again with --page and one of these ids:');
            $this->table(['Id', 'Title', 'Address'], $pages->map(fn (Page $page) => [$page->id, $page->title, $page->url])->all());

            return null;
        }

        return $pages->first();
    }

    private function timetableBlocks(mixed $content): Collection
    {
        return collect($content)->filter(fn ($block) => ($block->layout ?? null) === 'timetable');
    }

    /**
     * Apostrophes are escaped so that the JSON can sit inside single quotes.
     */
    private function encode(Collection $rows): string
    {
        $timetable = [];

        foreach ($rows as $row) {
            $timetable[$row->level][$row->day][] = $row->start_time;
        }

        return json_encode($timetable, JSON_HEX_APOS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
