@extends("layouts.admin-app")

@section("content")
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Listagem de grupos</h5>
            <div class="float-right">
                <a href="{{ url("/grupos/novo") }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Novo grupo
                </a>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($grupos as $grupo)
                    <tr>
                        <th scope="row">{{ $grupo->id }}</th>
                        <td>{{ $grupo->nome }}</td>
                        <td>
                            <a href="{{ url('/grupos/'.$grupo->id.'/editar') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-pen"></i>
                            </a>

                            <a href="{{ url('/grupos/'.$grupo->id.'/excluir') }}"
                               class="btn btn-danger btn-sm botao-excluir">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push("js")
    <script>
        $(document).ready(() => {
            $(".botao-excluir").on("click", (event) => {
                event.preventDefault();

                const url = $(event.currentTarget).attr("href");

                fetch(url, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken
                    }
                }).then(async (retorno) => {
                    const dados = await retorno.json();

                    if (dados.status === true) {
                        toastr.success("Sucesso!", "Grupo excluído com sucesso.");

                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);

                        return;
                    }

                    toastr.error("Erro!", "Não foi possível excluir o grupo.");
                });

                return false;
            });
        });
    </script>
@endpush
