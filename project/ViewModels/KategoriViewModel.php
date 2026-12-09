<?php
class KategoriViewModel {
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
            [$this->esc($title), 'active', '', '', '', $content],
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
                <td>' . $this->esc($item['nama_kategori']) . '</td>
                <td>' . $this->esc($item['deskripsi']) . '</td>
                <td class="actions">
                    <a href="index.php?entity=kategori&action=edit&id=' . (int)$item['id'] . '" class="btn btn-edit">Edit</a>
                    <a href="index.php?entity=kategori&action=delete&id=' . (int)$item['id'] . '" class="btn btn-delete" onclick="return confirm(\'Hapus kategori ini?\')">Hapus</a>
                </td>
            </tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td colspan="4" class="empty">Belum ada data kategori.</td></tr>';
        }

        $view = file_get_contents(__DIR__ . '/../Views/kategori_list.html');
        $content = str_replace('{{rows}}', $rows, $view);
        return $this->renderLayout('Data Kategori', $content);
    }

    public function create() {
        $view = file_get_contents(__DIR__ . '/../Views/kategori_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{nama_kategori}}', '{{deskripsi}}'],
            ['Tambah Kategori', 'index.php?entity=kategori&action=store', '', ''],
            $view
        );
        return $this->renderLayout('Tambah Kategori', $content);
    }

    public function store($post) {
        $this->model->create(trim($post['nama_kategori']), trim($post['deskripsi']));
        header('Location: index.php?entity=kategori');
        exit;
    }

    public function edit($id) {
        $item = $this->model->getById($id);
        $view = file_get_contents(__DIR__ . '/../Views/kategori_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{nama_kategori}}', '{{deskripsi}}'],
            [
                'Edit Kategori',
                'index.php?entity=kategori&action=update&id=' . (int)$id,
                $this->esc($item['nama_kategori'] ?? ''),
                $this->esc($item['deskripsi'] ?? '')
            ],
            $view
        );
        return $this->renderLayout('Edit Kategori', $content);
    }

    public function update($id, $post) {
        $this->model->update($id, trim($post['nama_kategori']), trim($post['deskripsi']));
        header('Location: index.php?entity=kategori');
        exit;
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php?entity=kategori');
        exit;
    }
}
