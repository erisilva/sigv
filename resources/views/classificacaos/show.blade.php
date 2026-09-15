@extends('layouts.app')

@section('title', 'Classificação da Vaga' . ' - ' . __('Show'))

@section('content')
<div class="container-fluid">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="{{ route('classificacaos.index') }}">
          Classificação da Vaga
        </a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        {{ __('Show') }}
      </li>
    </ol>
  </nav>
</div>

<x-card title="Classificação da Vaga">
  <ul class="list-group list-group-flush">
    <li class="list-group-item">
      {{ 'Descrição : ' . $classificacao->descricao }}
    </li>
  </ul>
</x-card>

@can('classificacao-delete')
<x-btn-trash />
@endcan

<x-btn-back route="classificacaos.index" />

@can('classificacao-delete')
<x-modal-trash class="modal-sm">
  <form method="post" action="{{route('classificacaos.destroy', $classificacao->id)}}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">
      <x-icon icon='trash' /> {{ __('Delete this record?') }}
    </button>
  </form>
</x-modal-trash>
@endcan

@endsection

