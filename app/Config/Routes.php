<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('login', 'Home::logger');

$routes->post('try_login', 'EmpleadosController::index');

/* CRUD GRADOS */

$routes->get('grados', 'controlGrados::vistaGrados');

$routes->post('agregarGrado','controlGrados::agregarGrados');

$routes->get('eliminarGrado/(:num)','controlGrados::eliminarGrados/$1');

$routes->post('editarGrado/(:num)','controlGrados::actualizarGrados/$1');

/*CRUD ESTUDIANTES*/

$routes->get('estudiantes', 'controlEstudiantes::vistaEstudiantes');

$routes->post('agregarEstudiante','controlEstudiantes::agregarEstudiantes');

$routes->get('eliminarEstudiante/(:num)','controlEstudiantes::eliminarEstudiantes/$1');

$routes->post('editarEstudiante/(:num)','controlEstudiantes::editarEstudiantes/$1');

/*CRUD PRESTAMOS*/

$routes->get('prestamos','controlPrestamos::vistaPrestamos');

$routes->post('agregarPrestamo','controlPrestamos::agregarPrestamos');

$routes->get('eliminarPrestamo/(:num)','controlPrestamos::eliminarPrestamos/$1');

$routes->post('editarPrestamo/(:num)','controlPrestamos::editarPrestamos/$1');

/*CRUD LIBROS*/

$routes->get('libros','controlLibros::vistaLibros');

$routes->post('agregarLibro','controlLibros::agregarLibros');

$routes->get('eliminarLibro/(:num)','controlLibros::eliminarLibros/$1');

$routes->post('editarLibro/(:num)','controlLibros::editarLibros/$1');

/*CRUD EMPLEADOS*/

$routes->get('empleados','controlEmpleados::vistaEmpleados');

$routes->post('agregarEmpleado','controlEmpleados::agregarEmpleados');

$routes->get('eliminarEmpleado/(:num)','controlEmpleados::eliminarEmpleados/$1');

$routes->post('editarEmpleado/(:num)','controlEmpleados::editarEmpleados/$1');

/*CRUD ESTADOS*/

$routes->get('estados','controlEstados::vistaEstados');

$routes->post('agregarEstado','controlEstados::agregarEstados');

$routes->get('eliminarEstado/(:num)','controlEstados::eliminarEstados/$1');

$routes->post('editarEstado/(:num)','controlEstados::editarEstados/$1');

/*CRUD AUTORES*/

$routes->get('autores','controlAutores::vistaAutores');

$routes->post('agregarAutor','controlAutores::agregarAutores');

$routes->get('eliminarAutor/(:num)','controlAutores::eliminarAutores/$1');

$routes->post('editarAutor/(:num)','controlAutores::editarAutores/$1');

/*CRUD EDITORIALES*/

$routes->get('editoriales','controlEditoriales::vistaEditoriales');

$routes->post('agregarEditorial','controlEditoriales::agregarEditoriales');

$routes->get('eliminarEditorial/(:num)','controlEditoriales::eliminarEditoriales/$1');

$routes->post('editarEditorial/(:num)','controlEditoriales::editarEditoriales/$1');