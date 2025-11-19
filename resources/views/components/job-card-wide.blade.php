@props(['job'])

<x-panel class="flex gap-x-6">

    <div>
        <x-employer-logo :employer="$job->employer" />
    </div>

    <div class="flex-1 flex flex-col">
        <a class="self-start text-sm text-gray-600" href="#">{{ $job->employer->name }}</a>

        <h3 class="font-bold text-xl mt-3 group-hover:text-blue-600">
            <a href="{{ $job->url; }}" target="_blank">
                {{ $job->title }}
            </a>
        </h3>
        <p class="mt-auto text-sm text-gray-400">{{ $job->salary; }}</p>
    </div>

    <div class="space-x-1">
        @foreach($job->tags as $tag)
            <x-tag :tag="$tag" size='small' />
        @endforeach
    </div>
</x-panel>