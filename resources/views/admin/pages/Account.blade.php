@extends('admin.layouts.app')

@section('title', 'Manage Admins')

@section('content')

<div class="pc-container">

<div class="pc-content">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h4 class="mb-0">
        Manage Admins
    </h4>

    <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addAdminModal">

        Add Admin

    </button>

</div>

<div class="card border-0 shadow-sm">

<div class="card-body">

<table class="table table-bordered"
       id="myTable">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th width="250">
Action
</th>

</tr>

</thead>

<tbody>

@foreach($admins as $admin)

<tr id="adminRow{{ $admin->id }}">

<td>
{{ $admin->id }}
</td>

<td>
{{ $admin->name }}
</td>

<td>
{{ $admin->email }}
</td>

<td>

<button class="btn btn-warning btn-sm editAdmin"
        data-id="{{ $admin->id }}"
        data-name="{{ $admin->name }}"
        data-email="{{ $admin->email }}">

    Edit

</button>

<button class="btn btn-danger btn-sm deleteAdmin"
        data-id="{{ $admin->id }}">

    Delete

</button>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

</div>

<!-- ADD MODAL -->

<div class="modal fade"
     id="addAdminModal">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">

<h5>Add Admin</h5>

<button class="btn-close"
        data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="mb-3">

<label>Name</label>

<input type="text"
       class="form-control"
       id="name">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       class="form-control"
       id="email">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
       class="form-control"
       id="password">

</div>

<button class="btn btn-primary w-100"
        id="saveAdmin">

    Save Admin

</button>

</div>

</div>

</div>

</div>

<!-- EDIT MODAL -->

<div class="modal fade"
     id="editAdminModal">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">

<h5>Edit Admin</h5>

<button class="btn-close"
        data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<input type="hidden"
       id="edit_id">

<div class="mb-3">

<label>Name</label>

<input type="text"
       class="form-control"
       id="edit_name">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       class="form-control"
       id="edit_email">

</div>

<div class="mb-3">

<label>New Password</label>

<input type="password"
       class="form-control"
       id="edit_password">

</div>

<button class="btn btn-dark w-100"
        id="updateAdmin">

    Update Admin

</button>

</div>

</div>

</div>

</div>

<script>

$(document).ready(function(){

    $('#myTable').DataTable();

});

// =====================
// ADD ADMIN
// =====================

$("#saveAdmin").click(function(){

    $.ajax({

        url:'/admin/admin/store',

        type:'POST',

        data:{

            _token:'{{ csrf_token() }}',

            name:$('#name').val(),

            email:$('#email').val(),

            password:$('#password').val()

        },

        success:function(res){

            Swal.fire({

                icon:'success',

                title:'Success',

                text:res.message

            }).then(()=>{

                location.reload();

            });

        },

        error:function(xhr){

            Swal.fire({

                icon:'error',

                title:'Oops...',

                text:xhr.responseJSON.message

            });

        }

    });

});

// =====================
// EDIT OPEN
// =====================

$(document).on(
'click',
'.editAdmin',
function(){

    $('#edit_id').val(
        $(this).data('id')
    );

    $('#edit_name').val(
        $(this).data('name')
    );

    $('#edit_email').val(
        $(this).data('email')
    );

    $('#editAdminModal').modal('show');

});

// =====================
// UPDATE ADMIN
// =====================

$("#updateAdmin").click(function(){

    let id = $('#edit_id').val();

    $.ajax({

        url:'/admin/admin/update/' + id,

        type:'POST',

        data:{

            _token:'{{ csrf_token() }}',

            name:$('#edit_name').val(),

            email:$('#edit_email').val(),

            password:$('#edit_password').val()

        },

        success:function(res){

            Swal.fire({

                icon:'success',

                title:'Success',

                text:res.message

            }).then(()=>{

                location.reload();

            });

        }

    });

});

// =====================
// DELETE ADMIN
// =====================

$(document).on(
'click',
'.deleteAdmin',
function(){

    let id = $(this).data('id');

    Swal.fire({

        title:'Delete Admin?',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'Delete'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'/admin/admin/delete/' + id,

                type:'DELETE',

                data:{
                    _token:'{{ csrf_token() }}'
                },

                success:function(res){

                    if(res.status){

                        $('#adminRow'+id).remove();

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:res.message

                        });

                    }else{

                        Swal.fire({

                            icon:'error',

                            title:'Oops...',

                            text:res.message

                        });

                    }

                }

            });

        }

    });

});

</script>

@endsection