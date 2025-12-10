<div>
    @props(['field'])

    @error($field)
        <div class="alert alert-danger p-1 py-2" role="alert" style="margin-bottom: 5px; font-size: 14px;">

            {{ $message }}
        </div>
    @enderror
</div>
