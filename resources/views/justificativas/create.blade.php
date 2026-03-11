@extends('layouts.app')

@section('title', 'Justificativas' . ' - ' . __('New'))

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
        {{ __('New') }}
      </li>
    </ol>
  </nav>
</div>

<div class="container">
  <form method="POST" action="{{ route('justificativas.store') }}">
    @csrf
    <div class="row g-3">
      <div class="col-12">
        <label for="descricao" class="form-label">Descrição</label>
        <input type="text" class="form-control @error('descricao') is-invalid @enderror" name="descricao" value="{{ old('descricao') ?? '' }}">
        @error('descricao')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-lg"><x-icon icon='plus-circle' /> {{ __('Save') }}</button>
        <hr class="border border-primary">
      </div>
    </div>
  </form>
</div>

<div class="container py-4">
    <div class="float-sm-end">

        @can('justificativa-create')
            <a href="{{ route('justificativas.create') }}" class="btn btn-secondary" role="button">
                <x-icon icon='file-earmark' />
                {{ __('New') }}
            </a>
        @endcan

        <a href="{{ route('justificativas.index') }}" class="btn btn-secondary" role="button">
            <x-icon icon='arrow-left-square' />
            Justificativas
        </a>

    </div>
</div>
@endsection
