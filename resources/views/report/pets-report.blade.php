@extends('layout.main')

@section('body')

    <div class="alert alert-success" role="alert">
        <h2>Relatótio de Pets</h2>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <table class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th style="width: 250px">Foto</th>
                                    <th>Nome</th>
                                    <th>Tutor</th>
                                    <th>Espécie</th>
                                    <th>Raça</th>
                                    <th>Peso</th>
                                    <th>Data Nascimento</th>
                                    <th>Observações</th>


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
