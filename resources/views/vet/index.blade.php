@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Veterinários</h2>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box-primary">
                    <div class="box-header">
                          <a href="vet/new" class="btn btn-success">Novo Veterinário</a>

                    </div>
                    <br>
                    <div class="box-body no-padding">
                        <table id="tb_default" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Celular</th>
                                    <th>Endereço</th>
                                    <th>Estado</th>
                                    <th style="width: 250px">&nbsp;</th>                               </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $vets as $vet )
                                    <tr>
                                        <td >{{ $vet->id }}</td>
                                        <td >{{ $vet->name }}</td>
                                        <td >{{ $vet->email }}</td>
                                        <td >{{ $vet->cell_phone}}</td>
                                        <td >{{ $vet->address }}</td>
                                        <td >{{ $vet->state}}</td>
                                        <td >
                                            <a href="/vet/edit/{{ $vet->id }}" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i>Editar</a>
                                            <a href="/vet/delete/{{ $vet->id }}" onclick="return confirm('Do you want to delete this record id = {{ $vet->name }} ?')" class="btn btn-danger btn-xs"><i class="fa fa-trash" >Excluir</i></a>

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
