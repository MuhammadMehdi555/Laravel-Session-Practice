<div>
    @if(session('success'))
    <div class="alert alert-success p-1 py-2" role="alert" style="margin-bottom: 5px; font-size: 14px;">
    {{session('success')}}
</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger p-1 py-2" role="alert" style="margin-bottom: 5px; font-size: 14px;">
    {{session('error')}}
    </div>
    @endif
</div>