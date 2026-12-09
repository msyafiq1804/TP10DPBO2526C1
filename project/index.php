<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/MenuModel.php';
require_once __DIR__ . '/Models/PelangganModel.php';
require_once __DIR__ . '/Models/PesananModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/MenuViewModel.php';
require_once __DIR__ . '/ViewModels/PelangganViewModel.php';
require_once __DIR__ . '/ViewModels/PesananViewModel.php';

$database = new Database();
$db = $database->getConnection();

$kategoriModel  = new KategoriModel($db);
$menuModel      = new MenuModel($db);
$pelangganModel = new PelangganModel($db);
$pesananModel   = new PesananModel($db);

$entity = $_GET['entity'] ?? 'pesanan';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($entity) {
    case 'kategori':
        $vm = new KategoriViewModel($kategoriModel);
        break;
    case 'menu':
        $vm = new MenuViewModel($menuModel, $kategoriModel);
        break;
    case 'pelanggan':
        $vm = new PelangganViewModel($pelangganModel);
        break;
    case 'pesanan':
    default:
        $vm = new PesananViewModel($pesananModel, $pelangganModel, $menuModel);
        break;
}

switch ($action) {
    case 'create':
        echo $vm->create();
        break;
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $vm->store($_POST);
        break;
    case 'edit':
        echo $vm->edit($id);
        break;
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $vm->update($id, $_POST);
        break;
    case 'delete':
        $vm->delete($id);
        break;
    case 'index':
    default:
        echo $vm->index();
        break;
}
