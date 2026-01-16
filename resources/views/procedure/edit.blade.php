@extends('layout.main')

@section('body')
 <div class="alert alert-warning" role="alert">
        <h2>Editar Procedimentos</h2>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <form role="form" action="/procedure/{{ $theProcedure->id }}" method="post">
                        @csrf

                         <div class="box-body">
                            <div class="form-group">
                                <label for="name">Nome</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $theProcedure->name }}" required
                                oninvalid="this.setCustomValidity('Campo Requerido')"
                                onchange="try{setCustomValidity('')}catch(e){}">
                            </div>
                            <div class="form-group">
                                <label for="price">Preço</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" value="{{ $theProcedure->price }}" placeholder="0.00" required>
                            </div>

                        </div>


                        </div>
                        <br>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-success">Salvar</button>

                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection
