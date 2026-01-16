@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Relatório de Procedimentos</h2>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <table  class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">
                                    <th>Nome</th>
                                    <th style="width: 150px">Valor(R$)</th>                             </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $procedures as $procedure )
                                    <tr>
                                        <td >{{ $procedure->id }}</td>
                                        <td >{{ $procedure->name }}</td>
                                        <td >{{ $procedure->price }}</td>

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
