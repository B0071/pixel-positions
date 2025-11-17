<x-panel class="flex flex-col text-center">
    <div class="self-start text-sm">Laracasts</div>
    <div class="py-8">
        <h3 class="font-bold text-lg group-hover:text-blue-600">Video Editor</h3>
        <p class="text-sm mt-4">Full-time - from $20,000</p>
    </div>
    <div class="flex justify-between items-center mt-auto">
        <div class="flex gap-1">
            <x-tag size='small'>Tag 1</x-tag>
            <x-tag size='small'>Tag 2</x-tag>
            <x-tag size='small'>Tag 3</x-tag>
        </div>
        <div>
            {{-- <img src="https://picsum.photos/42" class="rounded-xl"> --}}
            <x-employer-logo :width='42' />
        </div>
    </div>
</x-panel>