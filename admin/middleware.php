<?php

// Update the hasPermission function to return the permission value
function hasPermission($role_id, $module) {
    global $model;
    $permission = $model->getAllPermissionAndRolePermissions($role_id, $module);
    return $permission;
}

/*============================================
                INVENTORY
=============================================*/

function canAccessInventory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'inventory');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateInventory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'inventory');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadInventory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'inventory');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canUpdateInventory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'inventory');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteInventory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'inventory');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
          INVENTORY ASSIGNMENT 
=============================================*/

function canAccessAssignment() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'assignment');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateAssignment() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'assignment');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadAssignment() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'assignment');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canUpdateAssignment() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'assignment');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteAssignment() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'assignment');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
    PROPERTY ACKNOWLEDGEMENT RECEIPT (PAR)
=============================================*/

function canAccessPAR() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'par');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreatePAR() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'par');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadPAR() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'par');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canUpdatePAR() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'par');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeletePAR() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'par');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
    REPORT ON THE PHYSICAL COUNT PPE (RPCPPE)
=============================================*/

function canAccessRPCPPE() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'rpcppe');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateRPCPPE() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'rpcppe');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadRPCPPE() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'rpcppe');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canUpdateRPCPPE() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'rpcppe');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteRPCPPE() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'rpcppe');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
            END USER
=============================================*/

function canAccessEndUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'end_user');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateEndUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'end_user');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadEndUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'end_user');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} //reserve function

function canUpdateEndUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'end_user');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteEndUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'end_user');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
                    USER
=============================================*/

function canAccessUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'user');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'user');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'user');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

function canUpdateUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'user');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteUser() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'user');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}




/*============================================
                    ROLES
=============================================*/

function canAccessRole() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'role');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateRole() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'role');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadRole() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'role');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

function canUpdateRole() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'role');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteRole() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'role');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
                CATEGORIES
=============================================*/

function canAccessCategory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'categories');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateCategory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'categories');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadCategory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'categories');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

function canUpdateCategory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'categories');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteCategory() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'categories');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
                LOCATION
=============================================*/

function canAccessLocation() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'location');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateLocation() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'location');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadLocation() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'location');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

function canUpdateLocation() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'location');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteLocation() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'location');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

/*============================================
                ARTICLE
=============================================*/

function canAccessArticle() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'article');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateArticle() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'article');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadArticle() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'article');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

function canUpdateArticle() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'article');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteArticle() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'Article');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}




/*============================================
                GENERAL CONTENT
=============================================*/

function canAccessGeneralContent() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'general_content');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateGeneralContent() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'general_content');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadGeneralContent() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'general_content');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} //reserve read/view function

function canUpdateGeneralContent() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'general_content');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
} //reserve update function

function canDeleteGeneralContent() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'general_content');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
                    COMPONENTS
=============================================*/

function canAccessComponents() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'components');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canCreateComponents() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'components');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadComponents() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'components');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} //reserve read/view function

function canUpdateComponents() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'components');

    if ($rolePermissions && $rolePermissions['can_update'] == 1) {
        return true; 
    } else {
        return false; 
    }
} //reserve update function

function canDeleteComponents() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'components');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
}


/*============================================
                ACTIVITY LOG
=============================================*/

function canAccessActivityLog() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'activity_log');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canReadActivityLog() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'activity_log');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteActivityLog() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'activity_log');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 

/*============================================
                    REPORT
=============================================*/

function canAccessReport() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'report');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canGenerateReport() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'report');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDownloadReport() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'report');

    if ($rolePermissions && $rolePermissions['can_read'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 


/*============================================
                    ARCHIVES
=============================================*/

function canAccessArchives() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'archives');

    if ($rolePermissions && $rolePermissions['can_access'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canRestoreArchives() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'archives');

    if ($rolePermissions && $rolePermissions['can_create'] == 1) {
        return true; 
    } else {
        return false; 
    }
}

function canDeleteArchives() {
    $rolePermissions = hasPermission($_SESSION['userPermissions'], 'archives');

    if ($rolePermissions && $rolePermissions['can_delete'] == 1) {
        return true; 
    } else {
        return false; 
    }
} 


?>