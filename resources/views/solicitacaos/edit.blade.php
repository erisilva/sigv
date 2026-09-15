@extends('layouts.app')

@section('title', 'Solicitações' . ' - ' . __('Edit'))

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
                    {{ __('Edit') }}
                </li>
            </ol>
        </nav>
    </div>

    <div class="container">
        <x-flash-message status='success' message='message' />

        <form method="POST" action="{{ route('solicitacaos.update', $solicitacao->id) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">

                <div class="col-md-4">
                    <label for="sei" class="form-label">Nº SEI</label>
                    <input type="text" class="form-control @error('sei') is-invalid @enderror" name="sei"
                        value="{{ old('sei') ?? $solicitacao->sei }}">
                    @error('sei')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="cargo" class="form-label">Cargo <strong class="text-danger">(*)</strong></label>
                    <input type="text" class="form-control @error('cargo') is-invalid @enderror" name="cargo"
                        value="{{ old('cargo') ?? $solicitacao->cargo }}">
                    @error('cargo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="unidade" class="form-label">Unidade (Setor) <strong class="text-danger">(*)</strong></label>
                    <input type="text" class="form-control @error('unidade') is-invalid @enderror" name="unidade"
                        value="{{ old('unidade') ?? $solicitacao->unidade }}">
                    @error('unidade')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="superintendencia" class="form-label">Superintendência <strong class="text-danger">(*)</strong></label>
                    <input type="text" class="form-control @error('superintendencia') is-invalid @enderror" name="superintendencia"
                        value="{{ old('superintendencia') ?? $solicitacao->superintendencia }}">
                    @error('superintendencia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gestor" class="form-label">Gestor Solicitante <strong class="text-danger">(*)</strong></label>
                    <input type="text" class="form-control @error('gestor') is-invalid @enderror" name="gestor"
                        value="{{ old('gestor') ?? $solicitacao->gestor }}">
                    @error('gestor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Justificativa --}}
                <div class="col-md-6">
                    <label for="justificativa_id" class="form-label">Justificativa da Contratação <strong class="text-danger">(*)</strong></label>
                    <select class="form-select" id="justificativa_id" name="justificativa_id">
                        <option value="{{ $solicitacao->justificativa_id }}" selected="true">
                            &rarr; {{ $solicitacao->justificativa->descricao }}
                        </option>
                        @foreach($justificativas as $justificativa)
                            <option value="{{ $justificativa->id }}" @selected(old('justificativa_id') == $justificativa->id)>
                                {{ $justificativa->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('justificativa_id'))
                        <div class="text-danger">
                            {{ $errors->first('justificativa_id') }}
                        </div>
                    @endif
                </div>

                {{-- Situação --}}
                <div class="col-md-6">
                    <label for="situacao_id" class="form-label">Situação <strong class="text-danger">(*)</strong></label>
                    <select class="form-select" id="situacao_id" name="situacao_id">
                        <option value="{{ $solicitacao->situacao_id }}" selected="true">
                            &rarr; {{ $solicitacao->situacao->descricao }}
                        </option>
                        @foreach($situacaos as $situacao)
                            <option value="{{ $situacao->id }}" @selected(old('situacao_id') == $situacao->id)>
                                {{ $situacao->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('situacao_id'))
                        <div class="text-danger">
                            {{ $errors->first('situacao_id') }}
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label for="justificativa_descricao">Descrição da justificativa: <strong class="text-danger">(*)</strong></label>
                    <textarea class="form-control @error('justificativa_descricao') is-invalid @enderror" name="justificativa_descricao" rows="6" required>{{ old('justificativa_descricao') ?? $solicitacao->justificativa_descricao }}</textarea>
                    @error('justificativa_descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="resolutiva" class="form-label">Resolutiva</label>
                    <input type="text" class="form-control @error('resolutiva') is-invalid @enderror" name="resolutiva"
                        value="{{ old('resolutiva') ?? $solicitacao->resolutiva }}">
                    @error('resolutiva')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    {{-- espaço --}}
                </div>

                <div class="col-md-8">
                    <label for="servidor_substituido" class="form-label">Servidor Substituído:</label>
                    <input type="text" class="form-control @error('servidor_substituido') is-invalid @enderror" name="servidor_substituido"
                        value="{{ old('servidor_substituido') ?? $solicitacao->servidor_substituido }}">
                    @error('servidor_substituido')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Classificação --}}
                <div class="col-md-4">
                    <label for="classificacao_id" class="form-label">Classificação da Vaga <strong class="text-danger">(*)</strong></label>
                    <select class="form-select" id="classificacao_id" name="classificacao_id">
                        <option value="{{ $solicitacao->classificacao_id }}" selected="true">
                            &rarr; {{ $solicitacao->classificacao->descricao ?? '' }}
                        </option>
                        @foreach($classificacaos as $classificacao)
                            <option value="{{ $classificacao->id }}" @selected(old('classificacao_id') == $classificacao->id)>
                                {{ $classificacao->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('classificacao_id'))
                        <div class="text-danger">
                            {{ $errors->first('classificacao_id') }}
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <x-icon icon='pencil-square' />{{ __('Edit') }}
                    </button>
                    <hr class="border border-primary">
                </div>
            </div>
        </form>
    </div>

    <div class="container py-4">
        <div class="float-sm-end">

            @can('solicitacao-create')
                <a href="{{ route('solicitacaos.create') }}" class="btn btn-secondary" role="button">
                    <x-icon icon='file-earmark' />
                    {{ __('New') }}
                </a>
            @endcan

            <a href="{{ route('solicitacaos.index') }}" class="btn btn-secondary" role="button">
                <x-icon icon='arrow-left-square' />
                Solicitações
            </a>

        </div>
    </div>
@endsection
