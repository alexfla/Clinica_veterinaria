@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Clientes</h2>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box-primary">
                    <div class="box-header">
                          <a href="client/new" class="btn btn-success">Novo Cliente</a>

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
                                @foreach ( $clients as $client )
                                    <tr>
                                        <td >{{ $client->id }}</td>
                                        <td >{{ $client->name }}</td>
                                        <td >{{ $client->email }}</td>
                                        <td >{{ $client->cell_phone}}</td>
                                        <td >{{ $client->address }}</td>
                                        <td >{{ $client->state}}</td>
                                        <td >
                                            <a href="/client/edit/{{ $client->id }}" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i>Editar </a>
                                            <a href="/client/delete/{{ $client->id }}" onclick="return confirm('Do you want to delete this record id = {{ $client->name }} ?')" class="btn btn-danger btn-xs"><i class="fa fa-trash" >Excluir</i></a>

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
