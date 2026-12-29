<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Nova\Templates\LandingPageTemplate;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ImportTimetableTest extends TestCase
{
    // The tests run on the local database, so anything they write is rolled back.
    use DatabaseTransactions;

    private const OLD_ROWS = [['level' => "L'inizio", 'day' => 'Monday', 'start_time' => '09:00']];

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('pages')->update(['content' => null]);
    }

    private function salesPage(): Page
    {
        return Page::factory()->create(['slug' => 'join', 'template' => LandingPageTemplate::class, 'content' => json_encode([
            ['layout' => 'text', 'key' => 'a', 'attributes' => ['title' => 'Il caffè', 'options' => (object) []]],
            ['layout' => 'timetable', 'key' => 'b', 'attributes' => ['title' => 'Classes', 'timetable' => self::OLD_ROWS]],
        ])]);
    }

    private function content(Page $page): array
    {
        return json_decode(DB::table('pages')->where('id', $page->id)->value('content'), true);
    }

    public function test_it_replaces_the_timetable_and_leaves_the_rest_of_the_page_alone(): void
    {
        $page = $this->salesPage();

        $this->artisan('timetable:import', ['timetable' => '{"Level 0":{"Tuesday":["00:00","17:00"]},"Level 1":{"Saturday":["10:00"]}}'])
            ->assertSuccessful();

        $this->assertEquals([
            ['layout' => 'text', 'key' => 'a', 'attributes' => ['title' => 'Il caffè', 'options' => []]],
            ['layout' => 'timetable', 'key' => 'b', 'attributes' => ['title' => 'Classes', 'timetable' => [
                ['level' => 'Level 0', 'day' => 'Tuesday', 'start_time' => '00:00'],
                ['level' => 'Level 0', 'day' => 'Tuesday', 'start_time' => '17:00'],
                ['level' => 'Level 1', 'day' => 'Saturday', 'start_time' => '10:00'],
            ]]],
        ], $this->content($page));
    }

    public function test_the_undo_command_puts_the_old_timetable_back(): void
    {
        $page = $this->salesPage();

        Artisan::call('timetable:import', ['timetable' => '{"Level 0":{"Tuesday":["17:00"]}}']);
        $this->assertSame(1, preg_match("/--page={$page->id} '([^']+)'/", Artisan::output(), $undo));
        $this->artisan('timetable:import', ['timetable' => $undo[1], '--page' => $page->id])->assertSuccessful();

        $this->assertEquals(self::OLD_ROWS, $this->content($page)[1]['attributes']['timetable']);
    }

    public function test_it_changes_nothing_until_told_which_of_several_pages_to_update(): void
    {
        [$first, $second] = [$this->salesPage(), $this->salesPage()];
        $timetable = '{"Level 0":{"Tuesday":["17:00"]}}';

        $this->artisan('timetable:import', ['timetable' => $timetable])->assertFailed();
        $this->assertEquals(self::OLD_ROWS, $this->content($first)[1]['attributes']['timetable']);

        $this->artisan('timetable:import', ['timetable' => $timetable, '--page' => $second->id])->assertSuccessful();
        $this->assertEquals(self::OLD_ROWS, $this->content($first)[1]['attributes']['timetable']);
        $this->assertSame('17:00', $this->content($second)[1]['attributes']['timetable'][0]['start_time']);
    }

    /**
     * @dataProvider invalidTimetables
     */
    public function test_it_rejects_an_invalid_timetable(string $timetable): void
    {
        $page = $this->salesPage();

        $this->artisan('timetable:import', ['timetable' => $timetable])->assertFailed();

        $this->assertEquals(self::OLD_ROWS, $this->content($page)[1]['attributes']['timetable']);
    }

    public static function invalidTimetables(): array
    {
        return [
            'cut off when copied' => ['{"Level 0":{"Tuesday":["17:0'],
            'empty' => ['{}'],
            'unknown day' => ['{"Level 0":{"Martedì":["17:00"]}}'],
            'impossible time' => ['{"Level 0":{"Tuesday":["25:00"]}}'],
            'level without days' => ['{"Level 0":"17:00"}'],
        ];
    }
}
