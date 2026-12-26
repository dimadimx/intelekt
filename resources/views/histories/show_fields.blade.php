<div class="form-group">
    {!! Form::label('phone', 'Phone:') !!}
    <p>{{ \App\Support\Phone::format($history->phone) }}</p>
</div>

<div class="form-group">
    {!! Form::label('type', 'Type:') !!}
    <p>{{ $history->type }}</p>
</div>

<div class="form-group">
    {!! Form::label('date', 'Date:') !!}
    <p>{{ optional($history->date)->format('d-m-Y H:i:s') }}</p>
</div>

<div class="form-group">
    {!! Form::label('rings', 'Rings:') !!}
    <p>{{ $history->rings }}</p>
</div>

<div class="form-group">
    {!! Form::label('duration', 'Duration:') !!}
    <p>{{ $history->durationHuman() }} ({{ $history->duration }} s)</p>
</div>

<div class="form-group">
    {!! Form::label('coordinates', 'Coordinates:') !!}
    <p>{{ $history->coordinates }}</p>
</div>

<div class="form-group">
    {!! Form::label('user', 'User:') !!}
    <p>{{ $history->user ? $history->user->name : '' }}</p>
</div>

<div class="form-group">
    {!! Form::label('file', 'Recording:') !!}
    <p>
        <audio controls preload="none" src="{{ route('histories.file', $history->id) }}"></audio>
    </p>
    <p>
        <a href="{{ route('histories.file', $history->id) }}">{{ $history->file_name }}</a>
    </p>
</div>
