<?php
class PesananViewModel {
    private $pesananModel;
    private $pelangganModel;
    private $menuModel;

    public function __construct($pesananModel, $pelangganModel, $menuModel) {
        $this->pesananModel = $pesananModel;
        $this->pelangganModel = $pelangganModel;
        $this->menuModel = $menuModel;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{title}}', '{{active_kategori}}', '{{active_menu}}', '{{active_pelanggan}}', '{{active_pesanan}}', '{{content}}'],
            [$this->esc($title), '', '', '', 'active', $content],
            $layout
        );
    }

    private function buildPelangganOptions($selectedId = null) {
        $list = $this->pelangganModel->getAll();
        $options = '';
        foreach ($list as $p) {
            $selected = ($selectedId !== null && (int)$p['id'] === (int)$selectedId) ? 'selected' : '';
            $options .= '<option value="' . (int)$p['id'] . '" ' . $selected . '>' . $this->esc($p['nama_pelanggan']) . ' (' . $this->esc($p['no_hp']) . ')</option>';
        }
        return $options;
    }

    private function buildMenuOptions($selectedId = null) {
        $list = $this->menuModel->getAll();
        $options = '';
        foreach ($list as $m) {
            $selected = ($selectedId !== null && (int)$m['id'] === (int)$selectedId) ? 'selected' : '';
            $harga = number_format((int)$m['harga'], 0, ',', '.');
            $options .= '<option value="' . (int)$m['id'] . '" ' . $selected . '>' . $this->esc($m['nama_menu']) . ' - Rp ' . $harga . '</option>';
        }
        return $options;
    }

    public function index() {
        $items = $this->pesananModel->getAll();
        $rows = '';
        $no = 1;
        foreach ($items as $item) {
            $rows .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . $this->esc($item['nama_pelanggan']) . '</td>
                <td>' . $this->esc($item['nama_menu']) . '</td>
                <td>' . (int)$item['jumlah'] . '</td>
                <td>Rp ' . number_format((int)$item['total_harga'], 0, ',', '.') . '</td>
                <td>' . $this->esc($item['tanggal_pesan']) . '</td>
                <td class="actions">
                    <a href="index.php?entity=pesanan&action=edit&id=' . (int)$item['id'] . '" class="btn btn-edit">Edit</a>
                    <a href="index.php?entity=pesanan&action=delete&id=' . (int)$item['id'] . '" class="btn btn-delete" onclick="return confirm(\'Hapus pesanan ini?\')">Hapus</a>
                </td>
            </tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td colspan="7" class="empty">Belum ada data pesanan.</td></tr>';
        }

        $view = file_get_contents(__DIR__ . '/../Views/pesanan_list.html');
        $content = str_replace('{{rows}}', $rows, $view);
        return $this->renderLayout('Data Pesanan', $content);
    }

    public function create() {
        $view = file_get_contents(__DIR__ . '/../Views/pesanan_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{pelanggan_options}}', '{{menu_options}}', '{{jumlah}}', '{{tanggal_pesan}}'],
            [
                'Tambah Pesanan',
                'index.php?entity=pesanan&action=store',
                $this->buildPelangganOptions(),
                $this->buildMenuOptions(),
                '1',
                date('Y-m-d')
            ],
            $view
        );
        return $this->renderLayout('Tambah Pesanan', $content);
    }

    public function store($post) {
        $this->pesananModel->create((int)$post['id_pelanggan'], (int)$post['id_menu'], (int)$post['jumlah'], $post['tanggal_pesan']);
        header('Location: index.php?entity=pesanan');
        exit;
    }

    public function edit($id) {
        $item = $this->pesananModel->getById($id);
        $view = file_get_contents(__DIR__ . '/../Views/pesanan_form.html');
        $content = str_replace(
            ['{{form_title}}', '{{form_action}}', '{{pelanggan_options}}', '{{menu_options}}', '{{jumlah}}', '{{tanggal_pesan}}'],
            [
                'Edit Pesanan',
                'index.php?entity=pesanan&action=update&id=' . (int)$id,
                $this->buildPelangganOptions($item['id_pelanggan'] ?? null),
                $this->buildMenuOptions($item['id_menu'] ?? null),
                $this->esc($item['jumlah'] ?? '1'),
                $this->esc($item['tanggal_pesan'] ?? date('Y-m-d'))
            ],
            $view
        );
        return $this->renderLayout('Edit Pesanan', $content);
    }

    public function update($id, $post) {
        $this->pesananModel->update($id, (int)$post['id_pelanggan'], (int)$post['id_menu'], (int)$post['jumlah'], $post['tanggal_pesan']);
        header('Location: index.php?entity=pesanan');
        exit;
    }

    public function delete($id) {
        $this->pesananModel->delete($id);
        header('Location: index.php?entity=pesanan');
        exit;
    }
}
