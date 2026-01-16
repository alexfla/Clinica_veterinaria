@extends('layout.main')

@section('body')

<script>

   function close_modal(){
    $('#modalClientPet').modal('hide');
   }

   function add_client_to_pet(element){

   document.getElementById("id_client").value = document.getElementById("grid_client_pet").rows[element.parentNode.parentNode.rowIndex].cells[0].innerHTML;
   document.getElementById("client_pet").value = document.getElementById("grid_client_pet").rows[element.parentNode.parentNode.rowIndex].cells[1].innerHTML;

   close_modal();

   }
</script>

<!-- Modal Client -->
<div class="modal fade" id="modalClientPet" tabindex="-1" aria-labelledby="modalClientPetLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalClientPetLabel">Clientes</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table id="grid_client_pet" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Nome</th>
                                    <th style="width: 140px">&nbsp;</th>

                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $clients as $client )
                                    <tr>
                                        <td >{{ $client->id }}</td>
                                        <td >{{ $client->name }}</td>
                                        <td>
                                            <button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" onclick="add_client_to_pet(this)">Select</button>
                                            <i class="fa fa-plus"></i>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

      </div>
    </div>
  </div>
</div>

 <div class="alert alert-primary" role="alert">
        <h2>Novo Pet</h2>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <form role="form" action="/pet" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="name">Nome</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                oninvalid="this.setCustomValidity('Campo Requerido')"
                                onchange="try{setCustomValidity('')}catch(e){}">
                            </div>
                            <div class="form-group">
                                <label for="phot">Foto</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                            </div>

                            <div class="form-group">
                                <input type="hidden" class="form-control" id="id_client" name="id_client" required>
                            </div>

                             <div class="form-group">
                                <label for="client_pet">Tutor</label>
                                <input type="text" class="form-control" id="client_pet" name="client_pet" onkeydown="return false;" required>
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"data-bs-target="#modalClientPet">Selecionar Cliente</button>


                             <div class="form-group">
                                <label for="specie">Espécie</label>
                                <input type="text" class="form-control" id="specie" name="specie" >
                            </div>
                             <div class="form-group">
                                <label for="breed">Raça</label>
                                <input type="text" class="form-control" id="breed" name="breed" >
                            </div>
                            <div class="form-group">
                                <label for="color">Cor</label>
                                <input type="text" class="form-control" id="color" name="color" >
                            </div>
                            <div class="form-group">
                                <label for="height">Altura</label>
                                <input type="number" class="form-control" id="height" name="height" step="0.001" value="0.000" placeholder="0.000">
                            </div>
                            <div class="form-group">
                                <label for="Weight">Peso</label>
                                <input type="number" class="form-control" id="weight" name="weight" step="0.001" value="0.000" placeholder="0.000">
                            </div>
                            <div class="form-group">
                                <label for="gender">Sexo</label>
                                <select class="form-control" name="gender" id="gender">
                                    <option value=""></option>
                                    <option value="M">M</option>
                                    <option value="F">F</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="birth_date">Data Nascimento</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date"  required>
                            </div>
                            <div class="form-group">
                                <label for="father">Pai</label>
                                <input type="text" class="form-control" id="father" name="father" >
                            </div>
                            <div class="form-group">
                                <label for="mother">Mãe</label>
                                <input type="text" class="form-control" id="mother" name="mother" >
                            </div>
                            <div class="form-group">
                                <label >Observações</label>
                                <textarea class="form-control" name="observations" id="observations" rows="6"></textarea>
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
