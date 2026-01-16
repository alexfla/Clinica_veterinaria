@extends('layout.main')

@section('body')

<script>
// Veterinário

function close_modal_vets(){
    $('#modalVets').modal('hide');
}

function add_vet(element)
{
   document.getElementById("id_vet").value = document.getElementById("grid_vet").rows[element.parentNode.parentNode.rowIndex].cells[0].innerHTML;
   document.getElementById("vet_name").value = document.getElementById("grid_vet").rows[element.parentNode.parentNode.rowIndex].cells[1].innerHTML;

   close_modal_vets();
}

//Pet
function close_modal_pets(){
    $('#modalPets').modal('hide');
}

function add_pet(element)
{
   document.getElementById("id_pet").value = document.getElementById("grid_pet").rows[element.parentNode.parentNode.rowIndex].cells[0].innerHTML;
   document.getElementById("pet_name").value = document.getElementById("grid_pet").rows[element.parentNode.parentNode.rowIndex].cells[1].innerHTML;
   document.getElementById("client").value = document.getElementById("grid_pet").rows[element.parentNode.parentNode.rowIndex].cells[2].innerHTML;
   document.getElementById("specie").value = document.getElementById("grid_pet").rows[element.parentNode.parentNode.rowIndex].cells[3].innerHTML;

   close_modal_pets();
}

//Procedure
function close_modal_procedure(){
    $('#modalProcedure').modal('hide');
}
//add as procedures
function add_procedures_consultation(element)
{

   var table = document.getElementById("grid");
   var row = table.insertRow(1);

   var cell_id = row.insertCell(0);
   var cell_name = row.insertCell(1);
   var cell_price = row.insertCell(2);
   var cell_actions = row.insertCell(3);

   cell_id.innerHTML =  document.getElementById("grid_procedure").rows[element.parentNode.parentNode.rowIndex].cells[0].innerHTML;
   cell_name.innerHTML =  document.getElementById("grid_procedure").rows[element.parentNode.parentNode.rowIndex].cells[1].innerHTML;
   cell_price.innerHTML =  document.getElementById("grid_procedure").rows[element.parentNode.parentNode.rowIndex].cells[2].innerHTML;

            cell_actions.innerHTML = '<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" onclick="remove_procedure_consultation(this)">' +
               '<i class="fa fa-trash"></i>Delete</button>';


      //atualizar (aumentando a quantidade na tabela procediemntos)

   document.getElementById("qte_procedure_consultation").innerHTML =
         parseInt(document.getElementById("qte_procedure_consultation").innerHTML) + 1;

  //atualiza (aumenta o valor da tabela procediemtnos)


    document.getElementById("consultation_value").innerHTML =
    parseFloat(document.getElementById("consultation_value").innerHTML) +
    parseFloat(document.getElementById("grid_procedure").rows[element.parentNode.parentNode.rowIndex].cells[2].innerHTML);

    //Total value

    document.getElementById("total_value").value = document.getElementById("consultation_value").innerHTML;

   close_modal_procedure();

}

function remove_procedure_consultation(element)
{

    //atualiza(diminuindo a quantidade de ações)

   document.getElementById("qte_procedure_consultation").innerHTML =
         parseFloat(document.getElementById("qte_procedure_consultation").innerHTML)  - 1;
    //atualiza os valores

     document.getElementById("consultation_value").innerHTML =
    (parseFloat(document.getElementById("consultation_value").innerHTML) -
    parseFloat(document.getElementById("grid").rows[element.parentNode.parentNode.rowIndex].cells[2].innerHTML)).toFixed(2);

    // atualiza o valor Total

    document.getElementById("total_value").value = document.getElementById("consultation_value").innerHTML;
    // função delete linha

    document.getElementById("grid").deleteRow(element.parentNode.parentNode.rowIndex);

}

function check_fields()
{

    //Veterinário
if (!$("#vet_name").val()) {
    alert('The Consultationjust have a Vet!');
return false;
}

//Pet

if (!$("#pet_name").val()){
    alert('The Consultationjust have a Pet!');
return false;
}

//Procedures

if (document.getElementById("grid").rows.length < 2){

    alert('The Consultation must have Procedures!');

return false;
}

// generate json of procedures

var i;
var my_json = '[';

var qty_commas = document.getElementById("grid").rows.length -2;
 // - 2 bacause the fisrt row has the name of the check_fields

 // read all the procedires

 var table_procedures_consultation = document.getElementById("grid");

    document.getElementById("memo_procedures").value= '';

for (var i = 1, row;  row = table_procedures_consultation.rows[i]; i++) {

    my_json = my_json + '{"IDPROCEDURE":' + table_procedures_consultation.rows[i].cells[0].innerHTML + '}';

    if (qty_commas > 0){
        my_json = my_json + ',';
        qty_commas = qty_commas -1;

    }
}

my_json = my_json + ']';

document.getElementById('memo_procedures').value = my_json;

}

</script>

<!-- Modal Pet -->
<div class="modal fade" id="modalPets" tabindex="-1" aria-labelledby="modalPetsLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalPetsLabel">Pet</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


         <table id="grid_pet" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">
                                    <th>Nome</th>
                                    <th>Tutor</th>
                                    <th>Espécie</th>
                                    <th>Sexo</th>

                                    <th style="width: 140px">&nbsp;</th>                               </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $pets as $pet )
                                    <tr>
                                        <td >{{ $pet->id }}</td>
                                        <td >{{ $pet->name }}</td>
                                        <td >{{ $pet->client->name }}</td>
                                        <td >{{ $pet->specie }}</td>
                                        <td >{{ $pet->gender }}</td>
                                        <td >
                                        <button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" onclick="add_pet(this)">
                                            <i class="fa fa-plus"></i>Selecione </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>

      </div>
    </div>
  </div>
</div>

<!-- FIM Modal Pet -->

<!-- Modal Veterinário -->
<div class="modal fade" id="modalVets" tabindex="-1" aria-labelledby="modalVetsLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalVetsLabel">Veterinários</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


         <table id="grid_vet" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">
                                    <th>Nome</th>
                                    <th style="width: 140px">&nbsp;</th>                               </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $vets as $vet )
                                    <tr>
                                        <td >{{ $vet->id }}</td>
                                        <td >{{ $vet->name }}</td>
                                        <td >
                                        <button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" onclick="add_vet(this)">
                                            <i class="fa fa-plus"></i>Selecione </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>

      </div>
    </div>
  </div>
</div>
<!-- FM Modal Veterinário -->


<!-- Modal Procedure -->
<div class="modal fade" id="modalProcedure" tabindex="-1" aria-labelledby="modalProcedureLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalProcedureLabel">Procedimentos</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


         <table id="grid_procedure" class="table table-bordered table-striped">
                            <thead >
                                <tr>
                                    <th style="width: 10px">
                                    <th>Nome</th>
                                    <th>Preço</th>
                                    <th style="width: 140px">&nbsp;</th>                               </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ( $procedures as $procedure )
                                    <tr>
                                        <td >{{ $procedure->id }}</td>
                                        <td >{{ $procedure->name }}</td>
                                        <td >{{ $procedure->price }}</td>
                                        <td >
                                        <button type="button" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" onclick="add_procedures_consultation(this)">
                                            <i class="fa fa-plus"></i>Selecione </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>

      </div>
    </div>
  </div>
</div>
<!-- FM Modal Procedure -->

 <div class="alert alert-primary" role="alert">
        <h2>Novo Atendimento</h2>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <br>
                    <div class="box-body no-padding">
                        <form role="form" action="/consultation" method="post" onsubmit="return check_fields()">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="consultation_date">Data</label>
                                <input type="date" class="form-control" id="consultation_date" name="consultation_date" required
                                oninvalid="this.setCustomValidity('Campo Requerido')"
                                onchange="try{setCustomValidity('')}catch(e){}">
                            </div>

                            <!-- Veterinário -->

                            <h3 class="text-sucsess">Veterinário:</h3>

                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalVets">
                            Selecione o Veterinário
                            </button>

                             <div class="form-group">
                                <input hidden class="form-control" id="id_vet" name="id_vet" readonly>
                            </div>

                            <div class="form-group">
                                <label for="vet_name">Nome</label>
                                <input type="text" class="form-control" id="vet_name" name="vet_name" required readonly>
                            </div>

                            <!-- PET -->

                            <h3 class="text-danger">Pet:</h3>

                              <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPets">
                            Selecione o Pet
                            </button>

                             <div class="form-group">
                                <input hidden class="form-control" id="id_pet" name="id_pet" readonly>
                            </div>

                            <div class="form-group">
                                <label for="pet_name">Nome</label>
                                <input type="text" class="form-control" id="pet_name" name="pet_name" required readonly>
                            </div>

                            <div class="form-group">
                                <label for="specie">Espécie</label>
                                <input type="text" class="form-control" id="specie" name="specie" required readonly>
                            </div>

                            <div class="form-group">
                                <label for="client">Tutuor</label>
                                <input type="text" class="form-control" id="client" name="client" required readonly>
                            </div>

                             <!-- Procedimentos -->

                             <div hidden class="form-group">
                                <label for="total_value">Valor Total</label>
                                <input type="text" class="form-control" id="total_value" name="total_value" readonly>
                             </div>

                              <div hidden class="form-group">
                                <label for="memo_procedures">Memo Procedures</label>
                                <input type="text" class="form-control" id="memo_procedures" name="memo_procedures" readonly>
                             </div>

                            <h3 class="text-danger">Procedimentos:</h3>

                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProcedure">
                            Selecione o Procedimento
                            </button>


                            <table id="grid" class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nome</th>
                                        <th>Preço(R$)</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>

                            </table>

                            <div class="row justify-content-end">
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <h5>
                                        <span class="text-primary">Quantidade</span>
                                        <span class="text-primary" id="qte_procedure_consultation">0</span>
                                    </h5>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                <h5>
                                    <span class="text-danger">Total</span>
                                    <span class="text-danger" id="consultation_value">0.0</span>
                                </h5>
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
