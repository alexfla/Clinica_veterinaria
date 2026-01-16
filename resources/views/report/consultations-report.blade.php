@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Relatório de Atendimentos</h2>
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
                                    <th style="width: 10px"> </th>
                                    <th>Data</th>
                                    <th>Pet</th>
                                    <th>Tutor</th>
                                    <th>Veterinário</th>
                                    <th>Total(R$)</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $consultations as $consultation )
                                    <tr>
                                        <td >{{ $consultation->id }}</td>
                                        <td >{{ \Carbon\Carbon::parse($consultation->the_date)->format('d-m-Y') }}</td>
                                        <td >{{ $consultation->pet->name ?? '' }}</td>
                                        <td >{{ $consultation->pet->client->name ?? '' }}</td>
                                        <td >{{ $consultation->vet->name ?? '' }}</td>
                                        <td >{{ $consultation->total_cost}}</td>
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
