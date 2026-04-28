
<?php
 
 include_once "models/UserPermisos.php";
 if ($p == 1){
echo "
<nav class='mt-2'>
        <ul class='nav nav-pills nav-sidebar flex-column' data-widget='treeview' role='menu' data-accordion='false'>
          <li class='nav-item menu-open'>
           
        
          </li>
          <li class='nav-item'>
            <a href='inicio' class='nav-link'>
            <i class='nav-icon fas fa-chart-pie'></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>


          <li class='nav-item'>
          <a href='#' class='nav-link'>
            <i class='nav-icon fas fa-thumbtack'></i>
            <p>
              Asignaciones fija
              <i class='right fas fa-angle-left'></i>
            </p>
          </a>
          <ul class='nav nav-treeview'>
            <li class='nav-item'>
              <a href='asignacionf' class='nav-link'>
                <i class='fa fa-list nav-icon'></i>
                <p>Carga actual</p>
              </a>
            </li>
      
            <li class='nav-item'>
              <a href='#' class='nav-link'>
                <i class='fa fa-phone-volume nav-icon'></i>
                <p>
                Gestiones realizadas
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='gestionadarf' class='nav-link'>
                    <i class='nav-icon fas fa-phone'></i>
                    <p>Contactado</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='nogestionadarf' class='nav-link'>
                    <i class='nav-icon fas fa-phone-slash'></i>
                    <p>No Contactado</p>
                  </a>
                </li>
              
                </ul>
            </li>

            <li class='nav-item'>
              <a href='GestionesRealizadas' class='nav-link'>
              <i class='fas fa-clipboard'></i>
                <p>Historial de gestiones</p>
              </a>
            </li>

          </ul>

          
          <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fa-thumbtack'></i>
              <p>
                Asignaciones móvil 
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='asignaciones' class='nav-link'>
                  <i class='fa fa-list nav-icon'></i>
                  <p>Carga actual</p>
                </a>
              </li>



              <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-address-card nav-icon'></i>
                  <p>
                  Carga por mora C93
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                  <a href='M1' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 1</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='M2' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 2</p>
                  </a>
                </li>
                  <li class='nav-item'>
                  <a href='M3' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 3</p>
                  </a>
                </li>

                <li class='nav-item'>
                <a href='M4' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 4</p>
                </a>
              </li>

                 <li class='nav-item'>
                <a href='M5' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 5</p>
                </a>
              </li>





              

              
                </ul>



<li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-address-card nav-icon'></i>
                  <p>
                  Carga por mora C94
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                  <a href='M1C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 1</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='M2C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 2</p>
                  </a>
                </li>
                  <li class='nav-item'>
                  <a href='M3C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 3</p>
                  </a>
                </li>

                <li class='nav-item'>
                <a href='M4C94' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 4</p>
                </a>
              </li>

                 <li class='nav-item'>
                <a href='M5C94' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 5</p>
                </a>
              </li>





              

              
                </ul>


              </li>
        
              <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-phone-volume nav-icon'></i>
                  <p>
                  Gestiones realizadas
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='gestionadas' class='nav-link'>
                      <i class='nav-icon fas fa-phone'></i>
                      <p>Contactado</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='nocontactadas' class='nav-link'>
                      <i class='nav-icon fas fa-phone-slash'></i>
                      <p>No Contactado</p>
                    </a>
                  </li>
                
                  </ul>
              </li>

              <li class='nav-item'>
                <a href='GestionesRealizadas' class='nav-link'>
                <i class='fas fa-clipboard'></i>
                  <p>Historial de gestiones</p>
                </a>
              </li>

            </ul>

            




            <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fa-thumbtack'></i>
              <p>
                Cartera interna fija
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='gestionadasintf' class='nav-link'>
                  <i class='fa fa-list nav-icon'></i>
                  <p>Carga actual</p>
                </a>
              </li>
        
              <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-phone-volume nav-icon'></i>
                  <p>
                  Gestiones realizadas
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='gestionadasf' class='nav-link'>
                      <i class='nav-icon fas fa-phone'></i>
                      <p>Contactado</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='nocontactadasintf' class='nav-link'>
                      <i class='nav-icon fas fa-phone-slash'></i>
                      <p>No Contactado</p>
                    </a>
                  </li>
                
                  </ul>
              </li>

              <li class='nav-item'>
                <a href='GestionesRealizadas' class='nav-link'>
                <i class='fas fa-clipboard'></i>
                  <p>Historial de gestiones</p>
                </a>
              </li>

            </ul>







           








          <li class='nav-item'>
          <a href='#' class='nav-link'>
            <i class='nav-icon fas fa-thumbtack'></i>

           
            <p>
              Cartera  Interna móvil
              <i class='right fas fa-angle-left'></i>
            </p>
          </a>
          <ul class='nav nav-treeview'>
            <li class='nav-item'>
              <a href='asignacionesim' class='nav-link'>
                <i class='fa fa-list nav-icon'></i>
                <p>Carga actual móvil</p>
              </a>
            </li>
      
            <li class='nav-item'>
              <a href='#' class='nav-link'>
                <i class='fa fa-phone-volume nav-icon'></i>
                <p>
                Gestiones realizadas
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='gestionadasintm' class='nav-link'>
                    <i class='nav-icon fas fa-phone'></i>
                    <p>Contactado</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='nocontactadasintm' class='nav-link'>
                    <i class='nav-icon fas fa-phone-slash'></i>
                    <p>No Contactado</p>
                  </a>
                </li>
              
                </ul>
            </li>

        
            <li class='nav-item'>
              <a href='GestionesRealizadas' class='nav-link'>
              <i class='fas fa-clipboard'></i>
                <p>Historial de gestiones</p>
              </a>
            </li>

          </ul>



          <li class='nav-item'>
          <a href='#' class='nav-link'>
            <i class='nav-icon fas fa-chart-simple'></i>

           
            <p>
              Reporteria
              <i class='right fas fa-angle-left'></i>
            </p>
          </a>
          <ul class='nav nav-treeview'>
            <li class='nav-item'>
              <a href='rasignacion' class='nav-link'>
                <i class='nav-icon fas fa-chart-simple'></i>
                <p>Asignación</p>
              </a>
            </li>
      
            <li class='nav-item'>
              <a href='' class='nav-link'>
                <i class='nav-icon fas fa-chart-simple'></i>
                <p>
             Reportes Diarios
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='Diario' class='nav-link'>
                    <i class='nav-icon fas fa-download'></i> 
                    <p>Automático</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='Parametrizado' class='nav-link'>
                    <i class='nav-icon fas fa-download'></i>
                    <p>Parametrizado</p>
                  </a>
                </li>
              
                </ul>
            </li>

          </ul>



          <li class='nav-item'>
          <a href='recuperado' class='nav-link'>
          <i class='nav-icon fas fa-wallet'></i>
            <p>
            Cuentas Recuperadas
            </p>
          </a>
        </li>


          

          <li class='nav-item'>
          <a href='PromesasDiarias' class='nav-link'>
          <i class='nav-icon fas fa-calendar-days'></i>
            <p>
            Promesas Diarias
            </p>
          </a>
        </li>



    


      


          </li>


          
<li class='nav-header'> ADMINISTRACIÓN</li>
          <li class='nav-item'>
            <a href='user' class='nav-link'>
            <i class='nav-icon fas fa-users'></i>
              <p>
                Usuarios
              </p>
            </a>
          </li>

          <li class='nav-item'>
                <a href='gestiones' class='nav-link'>
                  <i class='nav-icon fas fa-folder-tree'></i>
                  <p>Gestiones</p>
                </a>
              </li>

           

              
          <li class='nav-item'>
                <a href='#' class='nav-link'>
                <i class='nav-icon fas fa-cloud-arrow-up'></i>
                  <p>
                  DATA
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='ImportData' class='nav-link'>
                      <i class='nav-icon fas fa-upload'></i>
                      <p>Cargar cartera móvil</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                  <a href='importardataf' class='nav-link'>
                    <i class='nav-icon fas fa-upload'></i>
                    <p>Cargar cartera fija</p>
                  </a>
                </li>

                  <li class='nav-item'>
                    <a href='nocontactadas' class='nav-link'>
                      <i class='nav-icon fas fa-eraser'></i>
                      <p>Limpiar Base</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='importpagos' class='nav-link'>
                      <i class='nav-icon fas fa-upload'></i>
                      <p>Cargar Pagos</p>
                    </a>
                  </li>

                  <li class='nav-item'>
                  <a href='imporinterna' class='nav-link'>
                    <i class='nav-icon fas fa-upload'></i>
                    <p>Cartera interna móvil</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='importcf' class='nav-link'>
                    <i class='nav-icon fas fa-upload'></i>
                    <p>Cartera interna fija</p>
                  </a>
                </li>
                  <li class='nav-item'>
                  <a href='ihss' class='nav-link'>
                    <i class='nav-icon fas fa-upload'></i>
                    <p>Base IHSS</p>
                  </a>
                </li>
                  </ul>
              </li>



              <li class='nav-item'>
                <a href='#' class='nav-link'>
                <i class='nav-icon fa fa-sitemap'></i>
                  <p>
                  ASIGNACIÓN
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='Asignacion' class='nav-link'>
                      <i class='nav-icon fa fa-layer-group'></i>
                      <p>Asignar</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='nocontactadas' class='nav-link'>
                      <i class='nav-icon fas fa-eraser'></i>
                      <p>Limpiar Base</p>
                    </a>
                  </li>
                  
                  </ul>

                  

                  <li class='nav-item'>
                  <a href='#' class='nav-link'>
                  <i class='nav-icon fas fa-hard-drive'></i>
                    <p>
                    Backup
                      <i class='fas fa-angle-left right'></i>
                    </p>
                  </a>
                  <ul class='nav nav-treeview'>
                    <li class='nav-item'>
                      <a href='Backup' class='nav-link'>
                        <i class='nav-icon fas fa-download'></i>
                        <p>Crear backup</p>
                      </a>
                    </li>
                    <li class='nav-item'>
                      <a href='nocontactadas' class='nav-link'>
                        <i class='nav-icon fas fa-download'></i>
                        <p>Exportar backup</p>
                      </a>
                    </li>
                    
                    
                    </ul>



              </li>
         
              <li class='nav-item'>
              <a href='gestiones' class='nav-link'>
                <i class='nav-icon fas fa-book'></i>
                <p>Documentación</p>
              </a>
            </li>
              
              <div class='dropdown-divider'></div>

              <li class='nav-item'>
              <a href='cerrar' class='nav-link'>
              <i class='nav-icon fas fa-square-xmark'></i>
                <p>
                Cerrar sesión
                </p>
              </a>
            </li> 

            </ul>
          </li>
                 
        </ul>
      </nav>";}
      else{


        echo "
<nav class='mt-2'>
        <ul class='nav nav-pills nav-sidebar flex-column' data-widget='treeview' role='menu' data-accordion='false'>
          <li class='nav-item menu-open'>
           
        
          </li>
          
          <li class='nav-item'>
          <a href='#' class='nav-link'>
            <i class='nav-icon fas fa-thumbtack'></i>
            <p>
              Asignaciones fija
              <i class='right fas fa-angle-left'></i>
            </p>
          </a>
          <ul class='nav nav-treeview'>
            <li class='nav-item'>
              <a href='asignacionf' class='nav-link'>
                <i class='fa fa-list nav-icon'></i>
                <p>Carga actual</p>
              </a>
            </li>

            
      
            <li class='nav-item'>
              <a href='#' class='nav-link'>
                <i class='fa fa-phone-volume nav-icon'></i>
                <p>
                Gestiones realizadas
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='gestionadarf' class='nav-link'>
                    <i class='nav-icon fas fa-phone'></i>
                    <p>Contactado</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='nogestionadarf' class='nav-link'>
                    <i class='nav-icon fas fa-phone-slash'></i>
                    <p>No Contactado</p>
                  </a>
                </li>
              
                </ul>
            </li>

            <li class='nav-item'>
              <a href='GestionesRealizadas' class='nav-link'>
              <i class='fas fa-clipboard'></i>
                <p>Historial de gestiones</p>
              </a>
            </li>

          </ul>

          
          <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fa-thumbtack'></i>
              <p>
                Asignaciones móvil
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='asignaciones' class='nav-link'>
                  <i class='fa fa-list nav-icon'></i>
                  <p>Carga actual</p>
                </a>
              </li>

              <li class='nav-item'>
              <a href='#' class='nav-link'>
                <i class='fa fa-address-card nav-icon'></i>
                <p>
                Carga por mora C93
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='M1' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 1</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='M2' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 2</p>
                  </a>
                </li>
                  <li class='nav-item'>
                  <a href='M3' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 3</p>
                  </a>
                </li>

                <li class='nav-item'>
                <a href='M4' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 4</p>
                </a>
              </li>

                 <li class='nav-item'>
                <a href='M5' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 5</p>
                </a>
              </li>
              
                </ul>


                <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-address-card nav-icon'></i>
                  <p>
                  Carga por mora C94
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                  <a href='M1C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 1</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='M2C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 2</p>
                  </a>
                </li>
                  <li class='nav-item'>
                  <a href='M3C94' class='nav-link'>
                    <i class='nav-icon fa fa-caret-square-o-right'></i>
                    <p>Mora 3</p>
                  </a>
                </li>

                <li class='nav-item'>
                <a href='M4C94' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 4</p>
                </a>
              </li>

                 <li class='nav-item'>
                <a href='M5C94' class='nav-link'>
                  <i class='nav-icon fa fa-caret-square-o-right'></i>
                  <p>Mora 5</p>
                </a>
              </li>





              

              
                </ul>
            </li>


        
              <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-phone-volume nav-icon'></i>
                  <p>
                  Gestiones realizadas
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='gestionadas' class='nav-link'>
                      <i class='nav-icon fas fa-phone'></i>
                      <p>Contactado</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='nocontactadas' class='nav-link'>
                      <i class='nav-icon fas fa-phone-slash'></i>
                      <p>No Contactado</p>
                    </a>
                  </li>
                
                  </ul>
              </li>

              <li class='nav-item'>
                <a href='GestionesRealizadas' class='nav-link'>
                <i class='fas fa-clipboard'></i>
                  <p>Historial de gestiones</p>
                </a>
              </li>

            </ul>

            <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fa-thumbtack'></i>
              <p>
                Cartera interna fija
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='gestionadasintf' class='nav-link'>
                  <i class='fa fa-list nav-icon'></i>
                  <p>Carga actual</p>
                </a>
              </li>
        
              <li class='nav-item'>
                <a href='#' class='nav-link'>
                  <i class='fa fa-phone-volume nav-icon'></i>
                  <p>
                  Gestiones realizadas
                    <i class='fas fa-angle-left right'></i>
                  </p>
                </a>
                <ul class='nav nav-treeview'>
                  <li class='nav-item'>
                    <a href='gestionadasf' class='nav-link'>
                      <i class='nav-icon fas fa-phone'></i>
                      <p>Contactado</p>
                    </a>
                  </li>
                  <li class='nav-item'>
                    <a href='nocontactadasintf' class='nav-link'>
                      <i class='nav-icon fas fa-phone-slash'></i>
                      <p>No Contactado</p>
                    </a>
                  </li>
                
                  </ul>
              </li>

              <li class='nav-item'>
                <a href='GestionesRealizadas' class='nav-link'>
                <i class='fas fa-clipboard'></i>
                  <p>Historial de gestiones</p>
                </a>
              </li>

            </ul>







           








          <li class='nav-item'>
          <a href='#' class='nav-link'>
            <i class='nav-icon fas fa-thumbtack'></i>

           
            <p>
              Cartera  Interna móvil
              <i class='right fas fa-angle-left'></i>
            </p>
          </a>
          <ul class='nav nav-treeview'>
            <li class='nav-item'>
              <a href='asignacionesim' class='nav-link'>
                <i class='fa fa-list nav-icon'></i>
                <p>Carga actual móvil</p>
              </a>
            </li>
      
            <li class='nav-item'>
              <a href='#' class='nav-link'>
                <i class='fa fa-phone-volume nav-icon'></i>
                <p>
                Gestiones realizadas
                  <i class='fas fa-angle-left right'></i>
                </p>
              </a>
              <ul class='nav nav-treeview'>
                <li class='nav-item'>
                  <a href='gestionadasintm' class='nav-link'>
                    <i class='nav-icon fas fa-phone'></i>
                    <p>Contactado</p>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href='nocontactadasintm' class='nav-link'>
                    <i class='nav-icon fas fa-phone-slash'></i>
                    <p>No Contactado</p>
                  </a>
                </li>
              
                </ul>
            </li>

        
            <li class='nav-item'>
              <a href='GestionesRealizadas' class='nav-link'>
              <i class='fas fa-clipboard'></i>
                <p>Historial de gestiones</p>
              </a>
            </li>

          </ul>

          <li class='nav-item'>-
          <a href='recuperado' class='nav-link'>
          <i class='nav-icon fas fa-wallet'></i>
            <p>
            Cuentas Recuperadas
            </p>
          </a>
        </li>


          

          <li class='nav-item'>
          <a href='PromesasDiarias' class='nav-link'>
          <i class='nav-icon fas fa-calendar-days'></i>
            <p>
            Promesas Diarias
            </p>
          </a>
        </li>



        <li class='nav-item'>
        <a href='Diario' class='nav-link'>
        <i class='nav-icon fas fa-chart-simple'></i>
          <p>
          Reporte Diario
          </p>
        </a>
      </li>

          

          <div class='dropdown-divider'></div>
          <li class='nav-item'>
          <a href='cerrar' class='nav-link'>
          <i class='nav-icon fas fa-square-xmark'></i>
            <p>
            Cerrar sesión
            </p>
          </a>
        </li> 

          </li>

        </ul>
      </nav>";
      }