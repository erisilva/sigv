@extends('layouts.app')

@section('title', 'Justificativas' . ' - ' . __('Show'))

@section('content')
<div class="container-fluid">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="{{ route('justificativas.index') }}">
          Justificativas
        </a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        {{ __('Show') }}
      </li>
    </ol>
  </nav>
</div>

<x-card title="Setor">
  <ul class="list-group list-group-flush">
    <li class="list-group-item">
      {{ 'Descrição : ' . $justificativa->descricao }}
    </li>
  </ul>
</x-card>

@can('justificativa-delete')
<x-btn-trash />
@endcan

<x-btn-back route="justificativas.index" />

@can('justificativa-delete')
<x-modal-trash class="modal-sm">
  <form method="post" action="{{route('justificativas.destroy', $justificativa->id)}}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">
      <x-icon icon='trash' /> {{ __('Delete this record?') }}
    </button>
  </form>
</x-modal-trash>
@endcan

@endsection
