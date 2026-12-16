
<link rel="stylesheet" href="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/vendor/libs/sweetalert2/sweetalert2.css" />

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Liste des rôles
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-edit'></i> {{@$bandeau}}
        </div>
    </div>

    <!-- Role cards -->
<div class="row g-4">
    @foreach ($roles as $role)
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card">
        <div class="card-body">
            <!--
          <div class="d-flex justify-content-between">
            <h6 class="fw-normal mb-2">Total 4 users</h6>
          </div>
        -->
          <div class="d-flex justify-content-between align-items-end mt-1">
            <div class="role-heading">
              <h4 class="mb-1">{{$role->label}}</h4>
              <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editRoleModal{{$role->id}}" class="role-edit-modal"><span>Modifier ce Rôle</span></a>
            </div>
            <a href="javascript:void(0);" class="text-muted"><i class="ti ti-copy ti-md"></i></a>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="row h-100">
          <div class="col-sm-5">
            <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-3">
              <!--
              <img src="../../assets/img/illustrations/add-new-roles.png" class="img-fluid mt-sm-4 mt-md-0" alt="add-new-roles" width="83">
              -->
            </div>
          </div>
          <div class="col-sm-7">
            <div class="card-body text-sm-end text-center ps-sm-0">
              <button data-bs-target="#addRoleModal" data-bs-toggle="modal" class="btn btn-primary mb-2 text-nowrap add-new-role">Ajouter Un Rôle</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12">
      <!-- Role Table -->
      <div class="card">
        <div class="card-datatable table-responsive">
            <table id="example" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th>Actions</th>
                        <th>Code</th>
                        <th>Rôle</th>
                        <th>Description du rôle</th>
                        <th>Crée le</th>
                        <th>Modifié le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                    <tr>
                        <td>
                            <button type="button" class="btn btn-icon rounded-pill btn-outline-success waves-effect" data-bs-toggle="modal" data-bs-target="#editRoleModal{{$role->id}}" aria-controls="offcanvasEnd">
                                <i class="tf-icons ti ti-pencil"></i>
                            </button> |
                            <button type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect" onclick="supprime_ligne_universelle('roles', id, 1);">
                                <i class="tf-icons ti ti-trash"></i>
                            </button>
                        </td>
                        <th>{{$role->id}}</th>
                        <td>{{$role->label}}</td>
                        <td>{{$role->description}}</td>
                        <td>{{$role->created_at}}</td>
                        <td>{{$role->updated_at}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
      </div>
      <!--/ Role Table -->
    </div>
  </div>
  <!--/ Role cards -->
  <!-- Add Role Modal -->
<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
      <div class="modal-content p-3 p-md-5">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-body">
          <div class="text-center mb-4">
            <h3 class="role-title mb-2">Ajout d'un nouveau rôle</h3>
            <p class="text-muted">Définir les permissions du rôle</p>
          </div>
          <!-- Add role form -->
          <form id="addRoleForm" class="row g-3" onsubmit="return false">
            <div class="col-12 mb-4">
              <label class="form-label" for="modalRoleName">Nom du rôle</label>
              <input type="text" id="modalRoleName" name="modalRoleName" class="form-control" placeholder="Enter a role name" tabindex="-1" />
            </div>
            <div class="col-12">
              <h5>Les permissions du rôle</h5>
              <!-- Permission table -->
              <div class="table-responsive">
                <table class="table table-flush-spacing">
                  <tbody>
                    <tr>
                      <td class="text-nowrap fw-medium">Accès administrateur <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Permet un accès complet au système"></i></td>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="select-all" />
                          <label class="form-check-label" for="selectAll">
                            Tout sélectionner
                          </label>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td class="text-nowrap fw-medium">Gestion des utilisateurs</td>
                      <td>
                        <div class="d-flex">
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementView" value="users_view" />
                            <label class="form-check-label" for="userManagementView">
                              Lire
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementEdit" value="users_edit" />
                            <label class="form-check-label" for="userManagementEdit">
                              Modifier
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementAdd" value="users_add" />
                            <label class="form-check-label" for="userManagementAdd">
                              Créer
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementDelete" value="users_delete" />
                            <label class="form-check-label" for="userManagementDelete">
                              Supprimer
                            </label>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td class="text-nowrap fw-medium">Gestion des rôles</td>
                      <td>
                        <div class="d-flex">
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="rolesManagementView" value="roles_view" />
                            <label class="form-check-label" for="rolesManagementView">
                              Lire
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="rolesManagementEdit" value="roles_edit" />
                            <label class="form-check-label" for="rolesManagementEdit">
                              Modifier
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="rolesManagementAdd" value="roles_add" />
                            <label class="form-check-label" for="rolesManagementAdd">
                              Créer
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="rolesManagementDelete" value="roles_delete" />
                            <label class="form-check-label" for="rolesManagementDelete">
                              Supprimer
                            </label>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td class="text-nowrap fw-medium">Gestion des permissions</td>
                      <td>
                        <div class="d-flex">
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="permissionsManagementView" value="permissions_view" />
                            <label class="form-check-label" for="permissionsManagementView">
                              Lire
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="permissionsManagementEdit" value="permissions_edit" />
                            <label class="form-check-label" for="permissionsManagementEdit">
                              Modifier
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="permissionsManagementAdd" value="permissions_add" />
                            <label class="form-check-label" for="permissionsManagementAdd">
                              Créer
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="permissionsManagementDelete" value="permissions_delete" />
                            <label class="form-check-label" for="permissionsManagementDelete">
                              Supprimer
                            </label>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- Permission table -->
            </div>
            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary me-sm-3 me-1">enregistrer</button>
              <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Abandonner</button>
            </div>
          </form>
          <!--/ Add role form -->
        </div>
      </div>
    </div>
  </div>
  <!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal{{$role->id}}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
      <div class="modal-content p-3 p-md-5">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-body">
          <div class="text-center mb-4">
            <h3 class="role-title mb-2">Modification de Rôle</h3>
            <p class="text-muted">Modifier les permissions du rôle</p>
          </div>
          <!-- Add role form -->
          <form id="editRoleForm" class="row g-3" onsubmit="return false">
            <div class="col-12 mb-4">
              <label class="form-label" for="modalRoleName">Nom du rôle</label>
              <input type="text" id="modalRoleName" name="modalRoleName" class="form-control" value="{{$role->label}}" tabindex="-1" />
            </div>
            <div class="col-12">
              <h5>Permissions du rôle</h5>
              <!-- Permission table -->
              <div class="table-responsive">
                <table class="table table-flush-spacing">
                  <tbody>
                    <tr>
                      <td class="text-nowrap fw-medium">Accès administrateur <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system"></i></td>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="selectAll" />
                          <label class="form-check-label" for="selectAll">
                            Tout sélectionner
                          </label>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td class="text-nowrap fw-medium">Gestion des utilisateurs</td>
                      <td>
                        <div class="d-flex">
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementView" />
                            <label class="form-check-label" for="userManagementView">
                              Lire
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementEdit" />
                            <label class="form-check-label" for="userManagementEdit">
                              Modifier
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementAdd" />
                            <label class="form-check-label" for="userManagementAdd">
                              Créer
                            </label>
                          </div>
                          <div class="form-check me-3 me-lg-5">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="userManagementDelete" />
                            <label class="form-check-label" for="userManagementDelete">
                              Supprimer
                            </label>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- Permission table -->
            </div>
            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary me-sm-3 me-1">Enregistrer</button>
              <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Abandonner</button>
            </div>
          </form>
          <!--/ Edit role form -->
        </div>
      </div>
    </div>
  </div>
  


    <div id="div_retour" class="col-12"></div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/js/app-access-roles.js"></script>


<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    $(document).ready(function() {
        $('#select-all').click(function() {
            var checked = this.checked;
            $('input[type="checkbox"]').each(function() {
            this.checked = checked;
        });
        })

        $('#selectAll').click(function() {
            var checked = this.checked;
            $('input[type="checkbox"]').each(function() {
            this.checked = checked;
        });
        })
    });
</script>



