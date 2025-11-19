@props(['job'])

<x-panel class="flex flex-col text-center">
    <div class="self-start text-sm text-gray-400">{{ $job->employer->name }}</div>
    <div class="py-8">
        <h3 class="font-bold text-lg group-hover:text-blue-600">
            <a href="{{ $job->url }}" target="_blank">
                {{ $job->title }}
            </a>
        </h3>
        <p class="text-sm mt-4">{{ $job->salary }}</p>
    </div>
    <div class="flex justify-between items-center mt-auto">
        <div class="flex gap-1">
            @foreach($job->tags as $tag)
                <x-tag :tag="$tag" size='small'/>
            @endforeach
        </div>
        <div>
            <x-employer-logo :width='42' :employer="$job->employer" />
        </div>
    </div>
</x-panel>