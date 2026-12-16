<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/vendor/libs/sweetalert2/sweetalert2.css" />
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Liste des permissions
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-edit'></i> {{@$bandeau}}
        </div>
    </div>

    <!-- Permission Table -->
    <div class="card">
        <div class="card">
            <div class="col-md">
                <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 2px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px">
                    <div class="card-header header-elements">
                        <div class="card-header-elements ms-auto">
                            <button type="button" class="btn btn-xs btn-primary" data-bs-toggle="modal" data-bs-target="#addPermissionModal"><span class="tf-icon ti ti-plus ti-xs me-1"></span>Ajouter Une Permission</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-datatable table-responsive">
                <table id="example" class="table table-striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Actions</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Crée le</th>
                            <th>Modifié le</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissions as $permission)
                        <tr>
                            <td>
                                <button type="button" class="btn btn-icon rounded-pill btn-outline-success waves-effect" data-bs-toggle="modal" data-bs-target="#editPermissionModal{{$permission->id}}" aria-controls="offcanvasEnd">
                                    <i class="tf-icons ti ti-pencil"></i>
                                </button> |
                                <button type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect" onclick="supprime_ligne_universelle('permissions', id, 1);" >
                                    <i class="tf-icons ti ti-trash"></i>
                                </button>
                            </td>
                            <td>{{$permission->name}}</td>
                            <td>{{$permission->description}}</td>
                            <td>{{$permission->created_at}}</td>
                            <td>{{$permission->updated_at}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--/ Permission Table -->
    <!-- Modal -->
    <!-- Add Permission Modal -->
    <div class="modal fade" id="addPermissionModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3 p-md-5">
          <button type="button" class="btn-close btn-pinned" id="btn_modal_add_permissions" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-body">
            <div class="text-center mb-4">
              <h3 class="mb-2">Ajout d'une nouvelle permission</h3>
              <p class="text-muted">Autorisations que vous pouvez attribuer à vos utilisateurs.</p>
            </div>
            <form id="addPermissionForm" class="row" >
              <div class="col-12 mb-3">
                <label class="form-label" for="modalPermissionName">Nom de la permission</label>
                <input type="text" id="addPermissionName" name="addPermissionName" onkeypress="return activate(event);" class="form-control" placeholder="Saisir le nom de la permission" autofocus />
              </div>
              <div class="col-12 mb-3">
                <label class="form-label" for="modalPermissionName">Description de la permission</label>
                <input type="text" id="addPermissionLabel" name="addPermissionLabel" class="form-control" placeholder="Saisir la description de la permission" autofocus />
              </div>
              <div class="col-12 text-center demo-vertical-spacing">
                <button type="button" onclick="SavePermissions();" class="btn btn-primary me-sm-3 me-1">enregistrer</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Abandonner</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!--/ Add Permission Modal -->

    <!-- Edit Permission Modal -->
    @foreach ($permissions as $permission)
    <div class="modal fade" id="editPermissionModal{{$permission->id}}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3 p-md-5">
          <button type="button" class="btn-close btn-pinned" id="btn_modal_permissions{{$permission->id}}" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-body">
            <div class="text-center mb-4">
              <h3 class="mb-2">Modification de l'autorisation "{{$permission->name}}"</h3>
              <p class="text-muted">Modifiez l'autorisation selon vos besoins.</p>
            </div>
            <div class="alert alert-warning" role="alert">
              <h6 class="alert-heading mb-2">Warning</h6>
              <p class="mb-0">En modifiant le nom de la permission, vous risquez de rompre la fonctionnalité des autorisations système. Veuillez vous assurer que vous êtes absolument certain avant de continuer.</p>
            </div>
            <form id="editPermissionForm" class="row">
                <div class="col-12 mb-3">
                <label class="form-label" for="editPermissionName">Nom de la permission</label>
                <input type="text" id="editPermissionName{{$permission->id}}" name="editPermissionName" class="form-control" value="{{$permission->name}}"/>
              </div>
              <div class="col-12 mb-3">
                <label class="form-label" for="editPermissionLabel">Description de la permission</label>
                <input type="text" id="editPermissionLabel{{$permission->id}}" name="editPermissionLabel" class="form-control" value="{{$permission->description}}" />
              </div>
              <div class="col-12 text-center demo-vertical-spacing">
                <button type="button" onclick="EditPermissions({{$permission->id}});" class="btn btn-primary me-sm-3 me-1">enregistrer</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Abandonner</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    <!--/ Edit Permission Modal -->
    <!-- /Modal -->
</div>
<!-- / Content -->
<div id="div_retour" class="col-12"></div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/js/app-access-permission.js"></script>
<script src="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/js/modal-add-permission.js"></script>
<script src="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/js/modal-edit-permission.js"></script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
<script>
    function activate(e){

    if(e.which != 32) {


    }else{
    e.preventDefault();
    return false;
    }

    }
</script>
