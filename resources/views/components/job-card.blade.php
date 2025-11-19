@props(['job'])

<x-panel class="flex flex-col text-center">
    <div class="self-start text-sm text-gray-400">{{ $job->employer->name }}</div>
    <div class="py-8">
        <h3 class="font-bold text-lg group-hover:text-blue-600">{{ $job->title }}</h3>
        <p class="text-sm mt-4">{{ $job->salary }}</p>
    </div>
    <div class="flex justify-between items-center mt-auto">
        <div class="flex gap-1">
            @foreach($job->tags as $tag)
                <x-tag :tag="$tag" size='small'/>
            @endforeach
        </div>
        <div>
            {{-- <img src="https://picsum.photos/42" class="rounded-xl"> --}}
            <x-employer-logo :width='42' />
        </div>
    </div>
</x-panel>