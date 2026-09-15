@extends('layouts.app')

@section('title', ' Solicitações ')

@section('content')
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    Solicitações
            </ol>
        </nav>

        <x-flash-message status='success' message='message' />

        <x-btn-group label='MenuPrincipal' class="py-1">

            @can('solicitacao-create')
                <a class="btn btn-primary" href="{{ route('solicitacaos.create') }}" role="button"><x-icon
                        icon='file-earmark' />
                    {{ __('New') }}</a>
            @endcan

            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalFilter"><x-icon
                    icon='funnel' /> {{ __('Filters') }}</button>

            @can('solicitacao-export')
                <x-dropdown-menu title='Reports' icon='printer'>

                    <li>
                        <a class="dropdown-item" href="{{ route('solicitacaos.export.xls') }}"><x-icon icon='file-earmark-spreadsheet-fill' />
                            {{ __('Export') . ' XLS' }}</a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ route('solicitacaos.export.csv') }}"><x-icon
                                icon='file-earmark-spreadsheet-fill' />
                            {{ __('Export') . ' CSV' }}</a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ route('solicitacaos.export.pdf') }}"><x-icon icon='file-pdf-fill' /> {{ __('Export') . ' PDF' }}</a>
                    </li>

                </x-dropdown-menu>
            @endcan

        </x-btn-group>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nº SEI</th>
                        <th>Cargo</th>
                        <th>Unidade(Setor)</th>
                        <th>Superintendência</th>
                        <th>Gestor Solicitante</th>
                        <th>Justificativa</th>
                        <th>Situação</th>
                        <th>Resolutiva</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($solicitacaos as $solicitacao)
                        <tr>
                            <td class="text-nowrap">
                                {{ $solicitacao->sei ?? '-' }}
                            </td>
                            <td>
                                {{ $solicitacao->cargo }}
                            </td>
                            <td>
                                {{ $solicitacao->unidade }}
                            </td>
                            <td>
                                {{ $solicitacao->superintendencia }}
                            </td>
                            <td>
                                {{ $solicitacao->gestor }}
                            </td>
                            <td>
                                {{ $solicitacao->justificativa->descricao }}
                            </td>
                            <td>
                                {{ $solicitacao->situacao->descricao }}
                            </td>
                            <td>
                                {{ $solicitacao->resolutiva ?? '-' }}
                            </td>
                            <td>
                                <x-btn-group label='Opções'>

                                    @can('solicitacao-edit')
                                        <a href="{{ route('solicitacaos.edit', $solicitacao->id) }}" class="btn btn-primary btn-sm"
                                            role="button"><x-icon icon='pencil-square' /></a>
                                    @endcan

                                    @can('solicitacao-show')
                                        <a href="{{ route('solicitacaos.show', $solicitacao->id) }}" class="btn btn-info btn-sm"
                                            role="button"><x-icon icon='eye' /></a>
                                    @endcan

                                </x-btn-group>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-pagination :query="$solicitacaos" />

    </div>

    <x-modal-filter class="modal-lg" :perpages="$perpages" icon='funnel' title='Filters'>

        <div class="container">
            <form method="GET" action="{{ route('solicitacaos.index') }}">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="sei" class="form-label">Nº SEI</label>
                        <input type="text" class="form-control" id="sei" name="sei"
                            value="{{ session()->get('solicitacao_sei') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="cargo" class="form-label">Cargo</label>
                        <input type="text" class="form-control" id="cargo" name="cargo"
                            value="{{ session()->get('solicitacao_cargo') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="unidade" class="form-label">Unidade (Setor)</label>
                        <input type="text" class="form-control" id="unidade" name="unidade"
                            value="{{ session()->get('solicitacao_unidade') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="superintendencia" class="form-label">Superintendência</label>
                        <input type="text" class="form-control" id="superintendencia" name="superintendencia"
                            value="{{ session()->get('solicitacao_superintendencia') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="justificativa_id" class="form-label">Justificativa</label>
                        <select class="form-select" id="justificativa_id" name="justificativa_id">
                            <option value="" selected="true">Exibir Todos ...</option>
                            @foreach($justificativas as $justificativa)
                                <option value="{{ $justificativa->id }}"
                                    @selected(session()->get('solicitacao_justificativa_id') == $justificativa->id)>
                                    {{ $justificativa->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="situacao_id" class="form-label">Situação</label>
                        <select class="form-select" id="situacao_id" name="situacao_id">
                            <option value="" selected="true">Exibir Todos ...</option>
                            @foreach($situacaos as $situacao)
                                <option value="{{ $situacao->id }}"
                                    @selected(session()->get('solicitacao_situacao_id') == $situacao->id)>
                                    {{ $situacao->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="resolutiva" class="form-label">Resolutiva</label>
                        <input type="text" class="form-control" id="resolutiva" name="resolutiva"
                            value="{{ session()->get('solicitacao_resolutiva') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="servidor_substituido" class="form-label">Servidor Substituído</label>
                        <input type="text" class="form-control" id="servidor_substituido" name="servidor_substituido"
                            value="{{ session()->get('solicitacao_servidor_substituido') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="classificacao_id" class="form-label">Classificação da Vaga</label>
                        <select class="form-select" id="classificacao_id" name="classificacao_id">
                            <option value="" selected="true">Exibir Todos ...</option>
                            @foreach($classificacaos as $classificacao)
                                <option value="{{ $classificacao->id }}"
                                    @selected(session()->get('solicitacao_classificacao_id') == $classificacao->id)>
                                    {{ $classificacao->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-sm"><x-icon icon='search' />
                            {{ __('Search') }}</button>

                        <a href="{{ route('solicitacaos.index', ['sei' => '', 'cargo' => '', 'unidade' => '', 'superintendencia' => '', 'gestor' => '', 'justificativa_id' => '', 'situacao_id' => '', 'resolutiva' => '', 'servidor_substituido' => '', 'classificacao_id' => '']) }}"
                            class="btn btn-secondary btn-sm" role="button"><x-icon icon='stars' /> {{ __('Reset') }}</a>
                    </div>

                </div>
            </form>
        </div>
    </x-modal-filter>

@endsection
@section('script-footer')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var perpage = document.getElementById('perpage');
            perpage.addEventListener('change', function () {
                perpage = this.options[this.selectedIndex].value;
                window.open("{{ route('solicitacaos.index') }}" + "?perpage=" + perpage, "_self");
            });
        });
    </script>
@endsection
