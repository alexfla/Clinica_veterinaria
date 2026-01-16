@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Pets</h2>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box-primary">
                    <div class="box-header">
                          <a href="pet/new" class="btn btn-success">Novo Pet</a>

                    </div>
                    <br>
                    <div class="box-body no-padding">
                        <table id="tb_default" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th style="width: 250px">Foto</th>
                                    <th>Name</th>
                                    <th>Tutor</th>
                                    <th>Espécie</th>
                                    <th>Raça</th>
                                    <th>Sexo</th>
                                    <th>Data Nascimento</th>
                                    <th>Observações</th>

                                    <th style="width: 250px">&nbsp;</th>                               </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $pets as $pet )
                                    <tr>
                                        <td >{{ $pet->id }}</td>
                                        <td ><img src="{{ asset('storage/' .$pet->photo_path) }}" alt="photo" style="max-width: 70%;"></td>
                                        <td >{{ $pet->name }}</td>
                                        <td >{{ $pet->client->name ?? '' }}</td>
                                        <td >{{ $pet->specie }}</td>
                                        <td >{{ $pet->breed}}</td>
                                        <td >{{ $pet->gender}}</td>
                                        <td >{{ \Carbon\Carbon::parse($pet->birth_date)->format('d/m/Y') }}</td>
                                        <td >{{ $pet->observations}}</td>
                                        <td >
                                            <a href="/pet/edit/{{ $pet->id }}" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i>Editar </a>
                                            <a href="/pet/delete/{{ $pet->id }}" onclick="return confirm('Do you want to delete this record id = {{ $pet->name }} ?')" class="btn btn-danger btn-xs"><i class="fa fa-trash" >Excluir</i></a>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
