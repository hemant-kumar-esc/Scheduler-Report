@php
    $inc = $ui['include_assets'] ?? true;
    $fw = $ui['framework'] ?? 'bootstrap';
@endphp
@if($inc)
    @if($fw === 'bootstrap')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
@endif
