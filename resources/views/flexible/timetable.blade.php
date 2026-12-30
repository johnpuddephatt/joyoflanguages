<div id="{{ $layout ? $layout->key() : null }}"
    class="{{ $layout->background_colour ?? '' }} {{ $layout->images ? 'pb-20' : 'pb-8 2xl:pb-16' }} relative overflow-hidden pt-8 lg:pt-16">

    <div class="{{ $class ?? 'mx-auto' }} container">
        <div
            class="{{ $layout->colour ?? 'bg-teal-light' }} {{ $layout->images ? ' pb-24 lg:pb-48' : null }} relative flex flex-col gap-2 rounded-3xl px-4 py-8 md:gap-4 lg:flex-row lg:p-16 2xl:gap-8">
            @if ($layout->squiggle == 1)
                <svg xmlns="http://www.w3.org/2000/svg" width="315.85" height="124.74"
                    class="absolute -left-72 top-4 h-auto w-96" viewBox="0 0 315.85 124.74">
                    <path fill="none" stroke="#ffce00" stroke-linecap="round" stroke-miterlimit="10"
                        stroke-width="3.84"
                        d="M313.94 21.42c-27.07 20-30.39-22.14-47.82-17.05-12.12 3.54-19 15.94-25.2 26.91s-15.11 22.74-27.73 23.27c-16.63.71-26.43-17.53-38.06-29.44-24.43-25-57.23-35.25-70-2.72-8 20.32-1.46 30.54 5.88 64.7 0 0 15.93 62.77-54.75 21.89-17.07-9.65-13.56-35-1.05-27.45s-35.95 42-53.3 1" />
                </svg>
            @endif
            <img class="w-2/3 max-w-md lg:mx-auto lg:w-2/5" src="{{ Storage::url($layout->image) }}" />

            <div class="{{ $layout->reverse ? 'lg:order-first' : null }} relative z-10 flex-1 pt-4 2xl:py-8">
                <h2 class="type-lg max-w-xl">{!! $layout->title !!}</h2>
                @if ($layout->subtitle)
                    <div class="type-sm">{{ $layout->subtitle }}</div>
                @endif
                @if ($layout->description)
                    <div class="prose prose-lg mt-4 lg:mt-8">@markdown($layout->description)</div>
                @endif

                <x-button x-on:click="document.body.classList.add('overflow-hidden'); $refs.modal_timetable.showModal()"
                    class="mt-6">View timetable</x-button>

                <dialog @close="document.body.classList.remove('overflow-hidden'); console.log('closing dialog')"
                    class="backdrop:bg-blue z-50 w-full max-w-xl overscroll-contain rounded-3xl border-[3px] border-black backdrop:overscroll-contain backdrop:bg-opacity-50 backdrop:backdrop-blur-md"
                    x-ref="modal_timetable">
                    <form method="dialog">
                        <button
                            class="absolute right-4 top-4 block w-10 rounded-full before:fixed before:inset-0 before:-z-10"
                            @click.stop="$refs.modal_timetable.close();"
                            aria-label="Close modal window">@svg('plus', ' rotate-45 rounded-full border-[3px] p-2  w-10 h-10')</button>
                        <div>
                            <div class="bg-beige bg-opacity-50 p-8 pb-4 pr-16">
                                <h2 class="type-sm mb-2">{{ $layout->modal_title }}</h2>
                                <p class="type-xs">{{ $layout->modal_subtitle }}</p>
                            </div>

                            <div class="p-8 pt-4" x-data="{
                                selectedTimezoneName: null,
                                selectedTimezone: null,
                                hideUnsociable: true,
                                timezones: {
                                    'Rome': 'Europe/Rome',
                                    'London': 'Europe/London',
                                    'California': 'America/Los_Angeles',
                                    'New York': 'America/New_York',
                                    'Cape Town': 'Africa/Johannesburg',
                                    'Sydney': 'Australia/Sydney',
                                    'Perth': 'Australia/Perth',
                                },
                                sourceTimezone: 'Europe/Rome',
                                dayNames: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                                rawSessions: {{ Js::from(collect($layout->timetable)->values()) }},
                                processedLevels: [],
                            
                                // Calendar/clock fields of an instant, as seen in a given IANA timezone
                                zoneParts(date, timeZone) {
                                    const parts = new Intl.DateTimeFormat('en-GB', {
                                        timeZone,
                                        hourCycle: 'h23',
                                        year: 'numeric',
                                        month: '2-digit',
                                        day: '2-digit',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        second: '2-digit',
                                    }).formatToParts(date).reduce((acc, part) => {
                                        acc[part.type] = part.value;
                                        return acc;
                                    }, {});
                            
                                    return {
                                        year: parseInt(parts.year),
                                        month: parseInt(parts.month),
                                        day: parseInt(parts.day),
                                        hour: parseInt(parts.hour),
                                        minute: parseInt(parts.minute),
                                        second: parseInt(parts.second),
                                    };
                                },
                            
                                // A timezone's UTC offset (ms) at a given instant, DST included
                                zoneOffset(date, timeZone) {
                                    const p = this.zoneParts(date, timeZone);
                                    const asUtc = Date.UTC(p.year, p.month - 1, p.day, p.hour, p.minute, p.second);
                                    return asUtc - Math.floor(date.getTime() / 1000) * 1000;
                                },
                            
                                // How far ahead of Italy a city is right now, in minutes. Recomputed on
                                // each view, so it follows daylight saving in both places instead of
                                // assuming a fixed gap.
                                offsetFromSource(timeZone) {
                                    const now = new Date();
                                    return (this.zoneOffset(now, timeZone) - this.zoneOffset(now, this.sourceTimezone)) / 60000;
                                },
                            
                                convertTime(originalDay, time, offsetMinutes) {
                                    const dayIndex = this.dayNames.indexOf(originalDay);
                                    const [hours, minutes] = time.split(':');
                            
                                    // A stand-in week starting Mon 1 Jan 2024, shifted in UTC so the
                                    // viewer's own timezone never enters into it
                                    const shifted = new Date(
                                        Date.UTC(2024, 0, 1 + dayIndex, parseInt(hours), parseInt(minutes)) +
                                        offsetMinutes * 60000
                                    );
                            
                                    // Map JS day (0=Sun, 1=Mon, ..., 6=Sat) to our custom order (Mon=0, ..., Sun=6)
                                    const jsDayIndex = shifted.getUTCDay();
                                    const customDayIndex = jsDayIndex === 0 ? 6 : jsDayIndex - 1;
                            
                                    return {
                                        day: this.dayNames[customDayIndex],
                                        time: shifted.getUTCHours().toString().padStart(2, '0') + ':' +
                                            shifted.getUTCMinutes().toString().padStart(2, '0'),
                                        sortKey: customDayIndex * 10000 + shifted.getUTCHours() * 100 + shifted.getUTCMinutes()
                                    };
                                },
                            
                                // Collapse classes that start at the same time into one slot with a count
                                groupByTime(sessions) {
                                    const slots = [];
                                    sessions.forEach(({ convertedTime }) => {
                                        const slot = slots.find(slot => slot.time === convertedTime);
                                        slot ? slot.count++ : slots.push({ time: convertedTime, count: 1 });
                                    });
                                    return slots;
                                },
                            
                                processSessions() {
                                    // Convert all sessions
                                    const offsetMinutes = this.offsetFromSource(this.selectedTimezone);
                                    const converted = this.rawSessions.map(session => {
                                        const result = this.convertTime(session.day, session.start_time, offsetMinutes);
                                        const hours = parseInt(result.time.split(':')[0]);
                                        return {
                                            ...session,
                                            convertedDay: result.day,
                                            convertedTime: result.time,
                                            sortKey: result.sortKey,
                                            visible: !this.hideUnsociable || (hours > 5 && hours < 22)
                                        };
                                    });
                            
                                    // Filter visible sessions and group by level > day
                                    const visible = converted.filter(s => s.visible);
                            
                                    // Group by level
                                    const byLevel = {};
                                    visible.forEach(session => {
                                        if (!byLevel[session.level]) byLevel[session.level] = [];
                                        byLevel[session.level].push(session);
                                    });
                            
                                    // For each level, group by converted day and sort
                                    this.processedLevels = Object.entries(byLevel).map(([level, sessions]) => {
                                        const byDay = {};
                                        sessions.forEach(session => {
                                            if (!byDay[session.convertedDay]) byDay[session.convertedDay] = [];
                                            byDay[session.convertedDay].push(session);
                                        });
                            
                                        // Sort sessions within each day by time
                                        Object.keys(byDay).forEach(day => {
                                            byDay[day].sort((a, b) => a.sortKey - b.sortKey);
                                        });
                            
                                        // Convert to array and sort days
                                        const dayGroups = Object.entries(byDay).map(([day, sessions]) => ({
                                            day,
                                            slots: this.groupByTime(sessions),
                                            sortKey: sessions[0].sortKey
                                        })).sort((a, b) => a.sortKey - b.sortKey);
                            
                                        return {
                                            level,
                                            sessionCount: sessions.length,
                                            dayGroups
                                        };
                                    });
                                }
                            
                            }" x-init="$watch('selectedTimezone', () => { if (selectedTimezone) processSessions() });
                            $watch('hideUnsociable', () => processSessions())">

                                <div x-show="!selectedTimezone">
                                    <h3 class="mb-2 text-center font-semibold">Select a location:</h3>
                                    <template x-for="(zone, timezone) in timezones">
                                        <button
                                            class="bg-beige mb-2 block w-full rounded bg-opacity-30 px-4 py-2 text-center transition hover:bg-opacity-20"
                                            @click.prevent="selectedTimezoneName = timezone, selectedTimezone = zone"
                                            x-text="timezone"></button>
                                    </template>
                                </div>

                                <template x-if="selectedTimezone">
                                    <div>
                                        <div class="lg: mb-4 flex-row gap-2 lg:flex">
                                            <p class="!leading-tight">We do our best to keep times consistent, but
                                                they
                                                are subject
                                                to change – e.g. due to daylight
                                                savings.</p>
                                            <button @click.prevent="selectedTimezone = null"
                                                class="bg-beige mb-4 flex flex-row items-center gap-1 rounded bg-opacity-20 p-1 hover:bg-opacity-50 max-md:ml-auto"><svg
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="h-5 w-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="whitespace-nowrap" x-text="selectedTimezoneName"></span>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="currentColor" class="h-5 w-5">
                                                    <path fill-rule="evenodd"
                                                        d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                        <label class="mb-4 flex cursor-pointer flex-row items-center gap-2 text-sm">
                                            <input type="checkbox" x-model="hideUnsociable"
                                                class="accent-teal h-4 w-4 shrink-0">
                                            Hide classes not suited to my timezone
                                        </label>
                                        <div class="">
                                            <template x-for="levelGroup in processedLevels" :key="levelGroup.level">
                                                <div class="mb-2" x-data="{ open: false }">
                                                    <button @click.prevent="open = !open"
                                                        class="bg-beige flex w-full flex-row items-center rounded bg-opacity-50 p-2 font-semibold transition hover:bg-opacity-80">
                                                        <span x-bind:class="{ '-rotate-90': !open }"
                                                            class="mr-2 inline-block transition">
                                                            @svg('chevron-down', 'inline-block w-3 h-3')
                                                        </span>

                                                        <span x-text="levelGroup.level"></span>
                                                        <span class="ml-2 text-sm font-medium"
                                                            x-text="levelGroup.sessionCount + ' weekly session' + (levelGroup.sessionCount == 1 ? '' : 's')"></span>

                                                        <span
                                                            class="ml-auto flex flex-row items-center rounded p-1 text-sm font-normal">
                                                            Show/hide
                                                        </span>

                                                    </button>
                                                    <div x-show="open" x-transition
                                                        class="divide-beige mb-4 divide-y divide-opacity-50">
                                                        <template x-for="dayGroup in levelGroup.dayGroups"
                                                            :key="dayGroup.day">
                                                            <template x-if="dayGroup.slots.length > 0">
                                                                <div class="flex flex-row items-start gap-4 py-2">
                                                                    <div class="w-24 shrink-0" x-text="dayGroup.day">
                                                                    </div>
                                                                    <div
                                                                        class="flex flex-1 flex-row flex-wrap gap-2 pt-0.5">
                                                                        <template x-for="slot in dayGroup.slots"
                                                                            :key="dayGroup.day + '-' + slot.time">
                                                                            <div
                                                                                class="bg-light-teal flex flex-row items-center gap-1 rounded bg-opacity-30 px-2 text-sm">
                                                                                <span x-text="slot.time"></span>
                                                                                <span x-show="slot.count > 1"
                                                                                    x-text="'x' + slot.count"
                                                                                    :title="slot.count + ' classes at this time'"
                                                                                    class="bg-blue -mr-1 rounded-full px-1.5 text-xs font-semibold text-white"></span>
                                                                            </div>
                                                                        </template>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </form>
                </dialog>

            </div>

            @if ($layout->images)
                <div
                    class="{{ $class ?? 'mx-auto max-w-7xl' }} relative -mt-12 flex-row gap-16 lg:-mt-36 lg:flex lg:px-24">
                    <svg class="absolute bottom-1/2 left-1/2 h-auto w-[300%] max-w-none -translate-x-1/2 lg:w-screen"
                        xmlns="http://www.w3.org/2000/svg" width="795.95" height="111.57" viewBox="0 0 795.95 111.57">
                        <path fill="none" stroke="#6292da" stroke-linecap="round" stroke-miterlimit="10"
                            stroke-width="4.15"
                            d="M2.08 77.55c14.73 12.73 40 10.15 51.9-5.29 7.08-9.22 11.08-22.89 22.42-25.43 10.26-2.29 19.36 6.34 26.64 13.92a360.89 360.89 0 0 0 34.49 31.5c3.77 3 8.65 6.12 13.08 4.2 2.7-1.18 4.33-3.91 5.77-6.48l26.32-46.9c3-5.3 6.16-10.82 11.33-14 10.33-6.37 23.76-1 34.08 5.37 0 0 28.56 39.37 42 47.35 20.11 12 53.92 13 35.95-29.1-13.7-32.09 85.81-7.31 96.86-17.25s25.37-18.07 40.08-16c12.58 1.79 15.49 86.63 27.82 89.71 20.54 5.14-1.71-62.05 24.39-50.5 10.66 4.72 26.66 28.34 35.67 20.94 13.25-10.88 36.72-33.61 54.2-31.92 26.39 2.55 26 33.76 49.07 46.79 5.07 2.86 113 62.19 159.77-92.44" />
                    </svg>

                    @foreach ($layout->images as $key => $image)
                        <div
                            class="{{ match ($key) {0 => '-rotate-6 max-lg:mx-auto',1 => 'rotate-3 max-lg:ml-auto max-md:-mt-[4rem] max-lg:-mt-[10rem]',2 => '-rotate-3  max-md:-mt-[10rem] max-lg:-mt-[20rem]'} }} rotate relative w-1/2 flex-1 lg:w-auto">
                            <x-library-image class="w-full" conversion="portrait" :image="$image->image"
                                :alt="'Photo of ' . $image->caption" />
                            <div
                                class="{{ match ($key) {0 => 'top-1/2 -left-4',1 => '-right-4 -bottom-4 ',2 => '-right-4 top-1/2'} }} absolute z-10 flex h-20 w-20 items-center justify-center rounded-full p-4 text-center text-sm font-bold !leading-none sm:h-24 sm:w-24 sm:text-base">

                                <svg class="absolute inset-0 -z-10 h-full w-full max-w-none"
                                    xmlns="http://www.w3.org/2000/svg" width="62.93" height="57.46"
                                    viewBox="0 0 62.93 57.46">
                                    <path class="fill-beige"
                                        d="M4.98 44.73c.28.49.56 1 .82 1.48 5.2 9.68 34.27 17.87 46.74 3.4 7.3-8.48 12.81-14.63 9.31-28.89C60.2 13.98 51.64-.11 33.03.02c0 0-25.31-1.48-32.13 21.4-3 10.05 2.34 20.34 4.08 23.31Z" />
                                </svg>
                                {{ $image->caption }}

                            </div>
                        </div>
                    @endforeach

                </div>
            @endif
        </div>
    </div>
</div>
