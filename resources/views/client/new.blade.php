@extends('layout.main')

@section('body')
 <div class="alert alert-primary" role="alert">
        <h2>New Client</h2>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <form role="form" action="/client" method="post">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                oninvalid="this.setCustomValidity('Campo Requerido')"
                                onchange="try{setCustomValidity('')}catch(e){}">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" class="form-control" id="email" name="email">
                            </div>
                             <div class="form-group">
                                <label for="cell_phone">Celular</label>
                                <input type="text" class="form-control" id="cell_phone" name="cell_phone" >
                            </div>
                             <div class="form-group">
                                <label for="address">Endereço</label>
                                <input type="text" class="form-control" id="address" name="address" >
                            </div>
                            <div class="form-group">
                                <label>State( states of Brazil):</label>
                                <select class="form-control" id="state" name="state">
                                    <option value="AC"></option>
                                    <option value="AC">AC</option>
                                    <option value="AL">AL</option>
                                    <option value="AP">AP</option>
                                    <option value="AM">AM</option>
                                    <option value="BA">BA</option>
                                    <option value="CE">CE</option>
                                    <option value="DF">DF</option>
                                    <option value="ES">ES</option>
                                    <option value="GO">GO</option>
                                    <option value="MA">MA</option>
                                    <option value="MT">MT</option>
                                    <option value="MS">MS</option>
                                    <option value="MG">MG</option>
                                    <option value="PA">PA</option>
                                    <option value="PB">PB</option>
                                    <option value="PR">PR</option>
                                    <option value="PE">PE</option>
                                    <option value="PI">PI</option>
                                    <option value="RJ">RJ</option>
                                    <option value="RN">RN</option>
                                    <option value="RS">RS</option>
                                    <option value="RO">RO</option>
                                    <option value="RR">RR</option>
                                    <option value="SC">SC</option>
                                </select>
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
