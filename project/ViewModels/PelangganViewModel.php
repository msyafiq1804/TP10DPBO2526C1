<?php
class PelangganViewModel {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{title}}', '{{active_kategori}}', '{{active_menu}}', '{{active_pelanggan}}', '{{active_pesanan}}', '{{content}}'],
            [$this->esc($title), '', '', 'active', '', $content],
            $layout
        );
    }

    public function index() {
        $items = $this->model->getAll();
        $rows = '';
        $no = 1;
        foreach ($items as $item) {
            $rows .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . $this->esc($item['nama_pelanggan']) . '</td>
                <td>' . $this->esc($item['no_hp']) . '</td>
                <td class="actions">
                    <a href="index.php?entity=pelanggan&action=edit&id=' . (int)$item['id'] . '" class="btn btn-edit">Edit</a>
                    <a href="index.php?entity=pelanggan&action=delete&id=' . (int)$item['id'] . '" class="btn btn-delete" onclick="return confirm(\'Hapus pelanggan ini?\')">Hapus</a>
                </td>
            </tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td colspan="4" class="empty">Belum ada data pelanggan.</td></tr>';
        }

        $view = file_get_contents(__DIR__ . '/../Views/pelanggan_list.html');
        $content = str_replace('{{rows}}', $rows, $view);
        return $this->renderLayout('Data Pelanggan', $content);
    }

    public function create() {
        $view = file_get_contents(__DIR__ . '/../Views/pelanggan_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{nama_pelanggan}}', '{{no_hp}}'],
            ['Tambah Pelanggan', 'index.php?entity=pelanggan&action=store', '', ''],
            $view
        );
        return $this->renderLayout('Tambah Pelanggan', $content);
    }

    public function store($post) {
        $this->model->create(trim($post['nama_pelanggan']), trim($post['no_hp']));
        header('Location: index.php?entity=pelanggan');
        exit;
    }

    public function edit($id) {
        $item = $this->model->getById($id);
        $view = file_get_contents(__DIR__ . '/../Views/pelanggan_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{nama_pelanggan}}', '{{no_hp}}'],
            [
                'Edit Pelanggan',
                'index.php?entity=pelanggan&action=update&id=' . (int)$id,
                $this->esc($item['nama_pelanggan'] ?? ''),
                $this->esc($item['no_hp'] ?? '')
            ],
            $view
        );
        return $this->renderLayout('Edit Pelanggan', $content);
    }

    public function update($id, $post) {
        $this->model->update($id, trim($post['nama_pelanggan']), trim($post['no_hp']));
        header('Location: index.php?entity=pelanggan');
        exit;
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php?entity=pelanggan');
        exit;
    }
}
