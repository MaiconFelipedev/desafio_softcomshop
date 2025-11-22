@extends("layouts.admin-app")

@section("content")
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Cadastro de Grupo</h5>
            <div class="float-right">
                <a href="{{ url("/grupos") }}" class="btn btn-dark">
                    <i class="fas fa-arrow-left"></i> Voltar para listagem
                </a>
            </div>
        </div>

        <div class="card-body">
            {!! Form::model($grupo, ['url' => url("/grupos/salvar"), "method" => "POST"]) !!}
                {!! Form::hidden("id") !!}

                <div class="row">
                    <div class="col-6">
                        <div class="form-group has-validation">
                            {!! Form::label('nome', 'Nome do grupo') !!}
                            {!! Form::text('nome', null, ["class" => "form-control"]) !!}
                            @error("nome")
                                <span class="text-danger">
                                    {!! $message !!}
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Salvar Grupo
                </button>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
