<div>

    @if ($allOption)
        <label for="{{ $name }}_all" 
            class="m-1 mb-2 flex items-center hover:text-sky-700 hover:cursor-pointer">
            <input type="radio" 
                name="{{ $name }}"
                id="{{ $name }}_all" 
                value="" @checked(!request($name))/>
            <span class="ml-2" onclick="document.getElementById('{{$name}}_all').click()">All</span>
        </label>
    @endif

    @foreach ($optionsWithLabels as $label => $option)
        <label for="{{ $name }}_{{ $option }}" class="m-1 mb-2 flex items-center hover:text-sky-700 hover:cursor-pointer">
            <input type="radio" 
                name="{{ $name }}"
                id="{{ $name }}_{{ $option }}" 
                value="{{ $option }}" @checked($option === ($value ?? request($name)))    
            >

            <span class="ml-2" onclick="document.getElementById('{{$name}}_{{ $option }}').click()">
                {{$label}}
            </span>
        </label>
    @endforeach

    @error($name)
        <div class="mt-1 text-red-500">
            {{ $message }}
        </div>
    @enderror
</div>
