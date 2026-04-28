<?php
$ruta = isset($_GET['ruta']) ? $_GET['ruta'] : 'login';
//var_dump($_GET);

if ($ruta  == 'inicio') {
    require_once "controllers/dashboard.controlles.php";
    $plantilla = new controladordashboard();
    $plantilla->ctrdashboard();
} elseif ($ruta  == 'asignaciones') {
    require_once "controllers/plantilla.controlles.php";
    $plantilla = new controladorplantilla();
    $plantilla->ctrPlantilla();
} elseif ($ruta  == 'asignacionesim') {
    require_once "controllers/asignainternam.controlles.php";
    $plantilla = new controladorAsignacioninteram();
    $plantilla->ctrAsignacioninternam();
} elseif ($ruta  == 'rasignacion') {
    require_once "controllers/Reporteasignacion.controlles.php";
    $plantilla = new controladorasignac();
    $plantilla->ctrasignac();
} elseif ($ruta  == 'reviewintm') {
    require_once "controllers/reviewintm.controlles.php";
    $plantilla = new controladorreviewintm();
    $plantilla->ctrreviewintm();
} elseif ($ruta  == 'review') {
    require_once "controllers/review.controlles.php";
    $plantilla = new controladorreview();
    $plantilla->ctrreview();
} elseif ($ruta  == 'login') {
    require_once "controllers/login.controlles.php";
    $plantilla = new controladorlogin();
    $plantilla->ctrlogin();
} elseif ($ruta  == 'user') {
    require_once "controllers/usuarios.controlles.php";
    $plantilla = new controladorusuarios();
    $plantilla->ctrusuarios();
} elseif ($ruta  == 'gestionadas') {
    require_once "controllers/gestionadas.controlles.php";
    $plantilla = new controladorgestionadas();
    $plantilla->ctrgestionadas();
} elseif ($ruta  == 'SaveGestion') {
    require_once "controllers/SaveGestion.php";
    $plantilla = new controladorGestionSave();
    $plantilla->ctrGestionSave();
} elseif ($ruta  == 'gestionadasf') {
    require_once "controllers/gestionadasf.controlles.php";
    $plantilla = new controladorgestionadasf();
    $plantilla->ctrgestionadasf();
} elseif ($ruta  == 'gestionadarf') {
    require_once "controllers/gestionadasrf.controlles.php";
    $plantilla = new controladorgestionadasrf();
    $plantilla->ctrgestionadasrf();
} elseif ($ruta  == 'eliminarpagos') {
    require_once "controllers/eliminarpagos.controlles.php";
    $plantilla = new controladoreliminarpagos();
    $plantilla->ctreliminarpagos();
} elseif ($ruta  == 'nogestionadarf') {
    require_once "controllers/nocontactadasf.controlles.php";
    $plantilla = new controladornocontactadasrf();
    $plantilla->ctrnocontactadasrf();
} elseif ($ruta  == 'importardataf') {
    require_once "controllers/importardataf.controlles.php";
    $plantilla = new controladorimportf();
    $plantilla->ctrimportf();
} elseif ($ruta  == 'what') {
    require_once "controllers/whatsapp.controlles.php";
    $plantilla = new controladorwhat();
    $plantilla->ctrwhat();
} elseif ($ruta  == 'whatintf') {
    require_once "controllers/whatsappintf.controlles.php";
    $plantilla = new controladorwhat();
    $plantilla->ctrwhat();
} elseif ($ruta  == 'importcf') {
    require_once "controllers/importcinternaf.controlles.php";
    $plantilla = new controladorimportcinternaf();
    $plantilla->ctrimportcinternaf();
} elseif ($ruta  == 'gestionadasintm') {
    require_once "controllers/gestionadasintm.controlles.php";
    $plantilla = new controladorgestionadasintm();
    $plantilla->ctrgestionadasintm();
} elseif ($ruta  == 'gestionadasintf') {
    require_once "controllers/asignainternaf.controlles.php";
    $plantilla = new controladorasignacioninteraf();
    $plantilla->ctrasignacioninternaf();
} elseif ($ruta  == 'reviewf') {
    require_once "controllers/reviewf.controlles.php";
    $plantilla = new controladorrf();
    $plantilla->ctrrf();
} elseif ($ruta  == 'asignacionf') {
    require_once "controllers/asignacionf.controller.php";
    $plantilla = new controladorasignacionf();
    $plantilla->ctrasignacionf();
} elseif ($ruta  == 'nocontactadasintm') {
    require_once "controllers/nocontactadasintm.controlles.php";
    $plantilla = new controladornocontactadasintm();
    $plantilla->ctrnocontactadasintm();
} elseif ($ruta  == 'nocontactadasintf') {
    require_once "controllers/nocontactadasintf.controlles.php";
    $plantilla = new controladornocontactadasintf();
    $plantilla->ctrnocontactadasintf();
} elseif ($ruta  == 'nocontactadas') {
    require_once "controllers/nocontactadas.controlles.php";
    $plantilla = new controladornocontactadas();
    $plantilla->ctrnocontactadas();
} elseif ($ruta  == 'gestiones') {
    require_once "controllers/gestiones.controlles.php";
    $plantilla = new controladorgestiones();
    $plantilla->ctrgestiones();
} elseif ($ruta  == 'deleteg') {
    require_once "controllers/DeleteGestion.controlles.php";
    $plantilla = new controladorDeleteG();
    $plantilla->ctrDeleteG();
} elseif ($ruta  == 'deleteR') {
    require_once "controllers/DeleteR.controlles.php";
    $plantilla = new controladorDeleteR();
    $plantilla->ctrDeleteR();
} elseif ($ruta  == 'deleteU') {
    require_once "controllers/DeleteU.controlles.php";
    $plantilla = new controladorDeleteU();
    $plantilla->ctrDeleteU();
} elseif ($ruta  == 'deleten') {
    require_once "controllers/DeleteN.controlles.php";
    $plantilla = new controladorDeleteN();
    $plantilla->ctrDeleteN();
} elseif ($ruta  == 'deleteC') {
    require_once "controllers/DeleteC.controlles.php";
    $plantilla = new controladorDeleteC();
    $plantilla->ctrDeleteC();
} elseif ($ruta  == 'AddGestion') {
    require_once "controllers/AgregarGestion.controlles.php";
    $plantilla = new controladorAddGestion();
    $plantilla->ctrAddGestion();
} elseif ($ruta  == 'gestiones2') {
    require_once "controllers/gestiones2.controlles.php";
    $plantilla = new controladorgestiones2();
    $plantilla->ctrgestiones2();
} elseif ($ruta  == 'recuperado') {
    require_once "controllers/recuperado.controlles.php";
    $plantilla = new controladorCuentasRecuperadas();
    $plantilla->ctrCuentasRecuperadas();
} elseif ($ruta  == 'eliminarc93') {
    require_once "controllers/eliminarc93.controlles.php";
    $plantilla = new controladoreliminarc93();
    $plantilla->ctreliminarc93();
} elseif ($ruta  == 'eliminartotal') {
    require_once "controllers/eliminartotal.controlles.php";
    $plantilla = new controladoreliminartotal();
    $plantilla->ctreliminartotal();
} elseif ($ruta  == 'eliminarc94') {
    require_once "controllers/eliminarc94.controlles.php";
    $plantilla = new controladoreliminarc94();
    $plantilla->ctreliminarc94();
} elseif ($ruta  == 'editarperfil') {
    require_once "controllers/editarperfil.controlles.php";
    $plantilla = new controladoreditarperfil();
    $plantilla->ctreditarperfil();
} elseif ($ruta  == 'importpagos') {
    require_once "controllers/ImportPagos.controlles.php";
    $plantilla = new controladorimportcinterna();
    $plantilla->ctrimportcinterna();
} elseif ($ruta  == 'imporinterna') {
    require_once "controllers/importcinterna.controlles.php";
    $plantilla = new controladorimportcinterna();
    $plantilla->ctrimportcinterna();
} elseif ($ruta  == 'ImportData') {
    require_once "controllers/ImportData.controlles.php";
    $plantilla = new controladorImportPagos2();
    $plantilla->ctrImportPagos2();
} elseif ($ruta  == 'ihss') {
    require_once "controllers/importarihss.controlles.php";
    $plantilla = new controladorimportihss();
    $plantilla->ctrimportihss();
} elseif ($ruta  == 'GestionesRealizadas') {
    require_once "controllers/GestionesRealizadas.controlles.php";
    $plantilla = new controladorGestionesRealizadas();
    $plantilla->ctrGestionesRealizadas();
} elseif ($ruta  == 'EditRef') {
    require_once "controllers/EditRef.controlles.php";
    $plantilla = new controladorEditRef();
    $plantilla->ctrEditRef();
} elseif ($ruta  == 'EditNum') {
    require_once "controllers/EditNum.controlles.php";
    $plantilla = new controladorEditNum();
    $plantilla->ctrEditNum();
} elseif ($ruta  == 'Parametrizado') {
    require_once "controllers/parametrizado.controlles.php";
    $plantilla = new controladorparametrizado();
    $plantilla->ctrparametrizado();
} elseif ($ruta  == 'Parametrizadoreport') {
    require_once "controllers/parametrizadoreport.controlles.php";
    $plantilla = new controladorparametrizadoreport();
    $plantilla->ctrparametrizadoreport();
} elseif ($ruta  == 'SaveEditRef') {
    require_once "controllers/GuardarReferencias.controlles.php";
    $plantilla = new controladorRef();
    $plantilla->ctrRef();
} elseif ($ruta  == 'Asignacion') {
    require_once "controllers/Asignacion.controlles.php";
    $plantilla = new controladorAsignacion();
    $plantilla->ctrAsignacion();
} elseif ($ruta  == 'ControladorAsig') {
    require_once "controllers/ParametrosAsig.controlles.php";
    $plantilla = new controladorParaAsig();
    $plantilla->ctrParaAsig();
} elseif ($ruta  == 'reviewsintf') {
    require_once "controllers/viewsintf.controlles.php";
    $plantilla = new controladorviewsintf();
    $plantilla->ctrviewsintf();
} elseif ($ruta  == 'cerrar') {
    require_once "controllers/cerrarsesion.controlles.php";
    $plantilla = new ControladorCerrarsesion();
    $plantilla->ctrcerrar();
} elseif ($ruta  == 'Backup') {
    require_once "controllers/Backup.controlles.php";
    $plantilla = new controladorBackup();
    $plantilla->ctrBackup();
} elseif ($ruta  == 'BackupE') {
    require_once "controllers/EjecutarBackup.controlles.php";
    $plantilla = new controladorBackupE();
    $plantilla->ctrBackupE();
} elseif ($ruta  == 'Gestores') {
    require_once "controllers/Gestores.controlles.php";
    $plantilla = new controladorGestores();
    $plantilla->ctrGestores();
} elseif ($ruta  == 'Gestor') {
    require_once "controllers/SaveGestor.controlles.php";
    $plantilla = new controladorSGestor();
    $plantilla->ctrSGestor();
} elseif ($ruta  == 'PromesasDiarias') {
    require_once "controllers/PromesasDiarias.controlles.php";
    $plantilla = new controladorPromesasDiarias();
    $plantilla->ctrPromesasDiarias();
} elseif ($ruta  == 'PerfilGestor') {
    require_once "controllers/PerfilGestor.controlles.php";
    $plantilla = new controladorPerfilG();
    $plantilla->ctrPerfilG();
} elseif ($ruta  == 'Diario') {
    require_once "controllers/ReporteDiario.php";
    $plantilla = new controladorDiario();
    $plantilla->ctrDiario();
} elseif ($ruta  == 'editarperfil2') {
    require_once "controllers/saveeditarperfil.controlles.php";
    $plantilla = new controladorsaveeditarperfil();
    $plantilla->ctrsaveeditarperfil();
} elseif ($ruta  == 'eliminarusuario') {
    require_once "controllers/eliminarusuario.controlles.php";
    $plantilla = new controladoreliminarusuario();
    $plantilla->ctrAeliminarusuario();
} elseif ($ruta  == 'M1') {
    require_once "controllers/M1.controlles.php";
    $plantilla = new controladorM1();
    $plantilla->ctrM1();
} elseif ($ruta  == 'M2') {
    require_once "controllers/M2_3.controlles.php";
    $plantilla = new controladorM2_3();
    $plantilla->ctrM2_3();
} elseif ($ruta  == 'M3') {
    require_once "controllers/M3.controlles.php";
    $plantilla = new controladorM3();
    $plantilla->ctrM3();
} elseif ($ruta  == 'M5') {
    require_once "controllers/M5.controlles.php";
    $plantilla = new controladorM5();
    $plantilla->ctrM5();
} elseif ($ruta  == 'M1C94') {
    require_once "controllers/M1C94.controlles.php";
    $plantilla = new controladorM1C94();
    $plantilla->ctrM1C94();
} elseif ($ruta  == 'M2C94') {
    require_once "controllers/M2C94.controlles.php";
    $plantilla = new controladorM2C94();
    $plantilla->ctrM2C94();
} elseif ($ruta  == 'M3C94') {
    require_once "controllers/M3C94.controlles.php";
    $plantilla = new controladorM3C94();
    $plantilla->ctrM3C94();
} elseif ($ruta  == 'M4C94') {
    require_once "controllers/M4C94.controlles.php";
    $plantilla = new controladorM4C94();
    $plantilla->ctrM4C94();
} elseif ($ruta  == 'M5C94') {
    require_once "controllers/M5C94.controlles.php";
    $plantilla = new controladorM5C94();
    $plantilla->ctrM5C94();
} elseif ($ruta  == 'actividad') {
    require_once "controllers/actividad.controlles.php";
    $plantilla = new controladoractividad();
    $plantilla->ctractividad();
} elseif ($ruta  == 'M4') {
    require_once "controllers/M4.controlles.php";
    $plantilla = new controladorM4();
    $plantilla->ctrM4();
} elseif ($ruta  == 'CC94') {
    require_once "controllers/CC94.controlles.php";
    $plantilla = new controladorCC94();
    $plantilla->ctrCC94();
} elseif ($ruta  == 'actividadintm') {
    require_once "controllers/actividadintm.controlles.php";
    $plantilla = new controladoractividadintm();
    $plantilla->ctractividadintm();
} elseif ($ruta  == 'ReporteEfectividadAsignacion') {
    require_once "controllers/ReporteAsig.controlles.php";
    $plantilla = new controladorRasignac();
    $plantilla->ctrRasignac();
} else {
    require_once "controllers/error.controlles.php";
    $plantilla = new controladorError();
    $plantilla->ctrError();
}