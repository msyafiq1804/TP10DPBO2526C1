<?php
class MenuViewModel {
    private $menuModel;
    private $kategoriModel;

    public function __construct($menuModel, $kategoriModel) {
        $this->menuModel = $menuModel;
        $this->kategoriModel = $kategoriModel;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{title}}', '{{active_kategori}}', '{{active_menu}}', '{{active_pelanggan}}', '{{active_pesanan}}', '{{content}}'],
            [$this->esc($title), '', 'active', '', '', $content],
            $layout
        );
    }

    private function buildKategoriOptions($selectedId = null) {
        $kategoris = $this->kategoriModel->getAll();
        $options = '';
        foreach ($kategoris as $k) {
            $selected = ($selectedId !== null && (int)$k['id'] === (int)$selectedId) ? 'selected' : '';
            $options .= '<option value="' . (int)$k['id'] . '" ' . $selected . '>' . $this->esc($k['nama_kategori']) . '</option>';
        }
        return $options;
    }

    public function index() {
        $items = $this->menuModel->getAll();
        $rows = '';
        $no = 1;
        foreach ($items as $item) {
            $rows .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . $this->esc($item['nama_menu']) . '</td>
                <td>' . $this->esc($item['nama_kategori']) . '</td>
                <td>Rp ' . number_format((int)$item['harga'], 0, ',', '.') . '</td>
                <td class="actions">
                    <a href="index.php?entity=menu&action=edit&id=' . (int)$item['id'] . '" class="btn btn-edit">Edit</a>
                    <a href="index.php?entity=menu&action=delete&id=' . (int)$item['id'] . '" class="btn btn-delete" onclick="return confirm(\'Hapus menu ini?\')">Hapus</a>
                </td>
            </tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td colspan="5" class="empty">Belum ada data menu.</td></tr>';
        }

        $view = file_get_contents(__DIR__ . '/../Views/menu_list.html');
        $content = str_replace('{{rows}}', $rows, $view);
        return $this->renderLayout('Data Menu', $content);
    }

    public function create() {
        $view = file_get_contents(__DIR__ . '/../Views/menu_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{kategori_options}}', '{{nama_menu}}', '{{harga}}'],
            ['Tambah Menu', 'index.php?entity=menu&action=store', $this->buildKategoriOptions(), '', ''],
            $view
        );
        return $this->renderLayout('Tambah Menu', $content);
    }

    public function store($post) {
        $this->menuModel->create((int)$post['id_kategori'], trim($post['nama_menu']), (int)$post['harga']);
        header('Location: index.php?entity=menu');
        exit;
    }

    public function edit($id) {
        $item = $this->menuModel->getById($id);
        $view = file_get_contents(__DIR__ . '/../Views/menu_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{kategori_options}}', '{{nama_menu}}', '{{harga}}'],
            [
                'Edit Menu',
                'index.php?entity=menu&action=update&id=' . (int)$id,
                $this->buildKategoriOptions($item['id_kategori'] ?? null),
                $this->esc($item['nama_menu'] ?? ''),
                $this->esc($item['harga'] ?? '')
            ],
            $view
        );
        return $this->renderLayout('Edit Menu', $content);
    }

    public function update($id, $post) {
        $this->menuModel->update($id, (int)$post['id_kategori'], trim($post['nama_menu']), (int)$post['harga']);
        header('Location: index.php?entity=menu');
        exit;
    }

    public function delete($id) {
        $this->menuModel->delete($id);
        header('Location: index.php?entity=menu');
        exit;
    }
}
