@extends('layout.main')

@section('body')
 <div class="alert alert-warning" role="alert">
        <h2>Edit Cliente</h2>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <form role="form" action="/client/{{ $theClient->id }}" method="post">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="name">Nome</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $theClient->name }}" required
                                oninvalid="this.setCustomValidity('Campo Requerido')"
                                onchange="try{setCustomValidity('')}catch(e){}">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" class="form-control" id="email" name="email" value="{{ $theClient->email }}">
                            </div>
                             <div class="form-group">
                                <label for="cell_phone">Celular</label>
                                <input type="text" class="form-control" id="cell_phone" name="cell_phone" value="{{ $theClient->cell_phone }}" >
                            </div>
                             <div class="form-group">
                                <label for="address">Endereço</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ $theClient->address }}" >
                            </div>
                            <div class="form-group">
                                <label>Estado:</label>
                                <select class="form-control" id="state" name="state" >
                                    <option value="" @if($theClient->state == "") {{ 'selected' }} @endif></option>
                                    <option value="AC" @if($theClient->state == "AC") {{ 'selected' }} @endif>AC</option>
                                    <option value="AL" @if($theClient->state == "AL") {{ 'selected' }} @endif>AL</option>
                                    <option value="AP" @if($theClient->state == "AP") {{ 'selected' }} @endif>AP</option>
                                    <option value="AM" @if($theClient->state == "AM") {{ 'selected' }} @endif>AM</option>
                                    <option value="BA" @if($theClient->state == "BA") {{ 'selected' }} @endif>BA</option>
                                    <option value="CE" @if($theClient->state == "CE") {{ 'selected' }} @endif>CE</option>
                                    <option value="DF" @if($theClient->state == "DF") {{ 'selected' }} @endif>DF</option>
                                    <option value="ES" @if($theClient->state == "ES") {{ 'selected' }} @endif>ES</option>
                                    <option value="GO" @if($theClient->state == "GO") {{ 'selected' }} @endif>GO</option>
                                    <option value="MA" @if($theClient->state == "MA") {{ 'selected' }} @endif>MA</option>
                                    <option value="MT" @if($theClient->state == "MT") {{ 'selected' }} @endif>MT</option>
                                    <option value="MS" @if($theClient->state == "MS") {{ 'selected' }} @endif>MS</option>
                                    <option value="MG" @if($theClient->state == "MG") {{ 'selected' }} @endif>MG</option>
                                    <option value="PA" @if($theClient->state == "PA") {{ 'selected' }} @endif>PA</option>
                                    <option value="PB" @if($theClient->state == "PB") {{ 'selected' }} @endif>PB</option>
                                    <option value="PR" @if($theClient->state == "PR") {{ 'selected' }} @endif>PR</option>
                                    <option value="PE" @if($theClient->state == "PE") {{ 'selected' }} @endif>PE</option>
                                    <option value="PI" @if($theClient->state == "PI") {{ 'selected' }} @endif>PI</option>
                                    <option value="RJ" @if($theClient->state == "RJ") {{ 'selected' }} @endif>RJ</option>
                                    <option value="RN" @if($theClient->state == "RN") {{ 'selected' }} @endif>RN</option>
                                    <option value="RS" @if($theClient->state == "RS") {{ 'selected' }} @endif>RS</option>
                                    <option value="RO" @if($theClient->state == "RO") {{ 'selected' }} @endif>RO</option>
                                    <option value="RR" @if($theClient->state == "RR") {{ 'selected' }} @endif>RR</option>
                                    <option value="SC" @if($theClient->state == "SC") {{ 'selected' }} @endif>SC</option>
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
