<x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index'), $job->title => '#']"/>
    <x-job-card :$job>
        <p class="text-sm text-slate-500 mb-4">
            {!! nl2br(e($job->description)) !!}
        </p>

        {{-- @can:
            Powyższy fragment kodu oznacza, że jest sprawdzane, czy aktualnie zalogowany użytkownik ma uprawnienia (zdolność) do wykonywania akcji 'apply' 
            na danym modelu Job. Logika decyzyjna związana z tym, czy użytkownik ma uprawnienia, będzie zdefiniowana w polityce związanej z modelem Job i akcją 
            'apply'. W pliku polityki będzie metoda, która sprawdzi, czy użytkownik ma odpowiednie uprawnienia do wykonania danej akcji na modelu Job. --}}
        @can('apply', $job)
            <x-link-butt :href="route('job.application.create', $job)">
                Apply
            </x-link-butt>
        @else
            <div class="text-center text-sm font-medium text-slate-500">
                You already applied to this job.
            </div>
        @endcan

    </x-job-card>


    <x-card class="mb-4">
        <h2 class="mb-4 taxt-lg font-medium">
            More {{$job->employer->company_name}} Jobs:
        </h2>

        <div class="text-sm text-slate-500">
            @foreach ($job->employer->jobs as $otherjob)
                <div class="mb-4 flex justify-between">
                    <div>
                        <div class="text-slate-700">
                            <a href="{{route('jobs.show', $otherjob)}}">
                                {{ $otherjob->title }}
                            </a>
                        </div>
                        <div class="text-xs">
                            {{ $otherjob->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div>${{number_format($otherjob->salary)  }}</div>
                </div>
            @endforeach
        </div>
    </x-card>
</x-layout>