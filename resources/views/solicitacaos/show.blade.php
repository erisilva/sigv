@extends('layouts.app')

@section('title', 'Solicitações - ' . __('Show'))

@section('content')
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('solicitacaos.index') }}">
                        Solicitações
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ __('Show') }}
                </li>
            </ol>
        </nav>
    </div>

    <form>
        <div class="container">

            <div class="row g-3">



                <div class="col-md-4">
                    <label for="sei" class="form-label">Nº SEI</label>
                    <input type="text" class="form-control" name="sei" value="{{ $solicitacao->sei }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="cargo" class="form-label">Cargo</label>
                    <input type="text" class="form-control" name="cargo" value="{{ $solicitacao->cargo }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="unidade" class="form-label">Unidade (Setor)</label>
                    <input type="text" class="form-control" name="unidade" value="{{ $solicitacao->unidade }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="superintendencia" class="form-label">Superintendência</label>
                    <input type="text" class="form-control" name="superintendencia" value="{{ $solicitacao->superintendencia }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="gestor" class="form-label">Gestor Solicitante</label>
                    <input type="text" class="form-control" name="gestor" value="{{ $solicitacao->gestor }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="gestor" class="form-label">Justificativa</label>
                    <input type="text" class="form-control" name="gestor" value="{{ $solicitacao->justificativa->descricao }}" disabled>
                </div>

                <div class="col-md-12">
                    <label for="justificativa_descricao" class="form-label">Justificativa da Contratação</label>
                    <textarea class="form-control" name="justificativa_descricao" rows="5" disabled>{{ $solicitacao->justificativa_descricao }}</textarea>
                </div>

                <div class="col-md-4">
                    <label for="situacao" class="form-label">Situação</label>
                    <input type="text" class="form-control" name="situacao" value="{{ $solicitacao->situacao->descricao }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="resolutiva" class="form-label">Resolutiva</label>
                    <input type="text" class="form-control" name="resolutiva" value="{{ $solicitacao->resolutiva }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="servidor_substituido" class="form-label">Servidor Substituído</label>
                    <input type="text" class="form-control" name="servidor_substituido" value="{{ $solicitacao->servidor_substituido }}" disabled>
                </div>

                <div class="col-md-4">
                    <label for="classificacao_vaga" class="form-label">Classificação da vaga</label>
                    <input type="text" class="form-control" name="classificacao_vaga" value="{{ $solicitacao->classificacao->descricao }}" disabled>
                </div>

            </div>

        </div>
    </form>


    @can('solicitacao-delete')
        <x-btn-trash />
    @endcan

    <div class="container py-4">
        <div class="float-sm-end">

            @can('solicitacao-create')
                <a href="{{ route('solicitacaos.create') }}" class="btn btn-primary btn-lg" role="button">
                    <x-icon icon='file-earmark' />
                    {{ __('New') }}
                </a>
            @endcan

            <a href="{{ route('solicitacaos.index') }}" class="btn btn-secondary btn-lg" role="button">
                <x-icon icon='arrow-left-square' />
                Solicitações
            </a>

        </div>
    </div>

    @can('solicitacao-delete')
        <x-modal-trash class="modal-sm">
            <form method="post" action="{{route('solicitacaos.destroy', $solicitacao->id)}}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <x-icon icon='trash' /> {{ __('Delete this record?') }}
                </button>
            </form>
        </x-modal-trash>
    @endcan

@endsection
