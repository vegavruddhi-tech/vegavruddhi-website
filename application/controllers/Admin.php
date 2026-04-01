<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library('hashids_lib');
        $this->Global = $this->Global_model->getdata();
    }
    
    public function index()
    {
        redirect('admin/dashboard');
    }
    
    public function dashboard()
    {
        $this->load->view('admin/dashboard', $this->Global);
    }
    
    public function modules() {
        $data['modules'] = $this->db->get('modules')->result();
        $this->load->view('admin/modules', $data);
    }
    
    public function add_module() {
        $data['modules'] = $this->db->get('modules')->result();
        $this->load->view('admin/add_module', $data);
    }
    
    public function save_module() {
        $module_name = $this->input->post('module_name');
        $table_name  = $this->input->post('table_name');
        $fields_json = $this->input->post('fields_json');
        $data = [
            'name'       => $module_name,
            'table_name' => $table_name,
            'fields'     => $fields_json
        ];
        $this->db->insert('modules', $data);
        $id = $this->db->insert_id();
        $hash = $this->hashids_lib->encode($id);
        $this->db->update('modules', ['hash' => $hash], ['id' => $id]);
        $this->_create_table_if_not_exists($table_name, json_decode($fields_json));
        redirect('admin/modules');
    }
    
    public function edit_module($hash) {
        $id = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $id])->row();
        if (!$module) show_404();
        $modules = $this->db->get('modules')->result();
        $module->fields = $module->fields ? $module->fields : '[]';
        $this->load->view('admin/edit_module', compact('module', 'modules'));
    }
    
    public function update_module($hash) {
        $id = $this->_decode($hash);
        $name = $this->input->post('module_name');
        $table = $this->input->post('table_name');
        $fields_json = $this->input->post('fields_json');
        $data = [
            'name'        => $name,
            'table_name'  => $table,
            'fields'      => $fields_json
        ];
        $this->db->where('id', $id)->update('modules', $data);
        $this->_sync_table_structure($table, json_decode($fields_json));
        redirect('admin/modules');
    }
    
    public function delete_module($hash) {
        $id = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $id])->row();
        if (!$module) show_404();
        if ($this->db->table_exists($module->table_name)) {
            $this->db->query("DROP TABLE IF EXISTS `{$module->table_name}`");
        }
        $this->db->delete('modules', ['id' => $id]);
        redirect('admin/modules');
    }
    
    public function fix_hashes()
    {
        $modules = $this->db->get('modules')->result();
        foreach ($modules as $m) {
            if (empty($m->hash)) {
                $hash = $this->hashids_lib->encode($m->id);
                $this->db->update('modules', ['hash' => $hash], ['id' => $m->id]);
            }
        }
        echo "Hashes generated successfully.";
    }
    
    public function test_hash()
    {
        echo $this->hashids_lib->encode(1);
    }
    
    public function module($hash) {
        $id = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $id])->row();
        if (!$module) show_404();
        $fields = json_decode($module->fields);
        $records = $this->db->order_by('id', 'ASC')->get($module->table_name)->result();
        $data = compact('module', 'fields', 'records');
        $this->load->view('admin/module_dynamic', $data);
    }
    
    public function add_record($hash) {
        $id = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $id])->row();
        $fields = json_decode($module->fields);
        $data = compact('module', 'fields');
        $this->load->view('admin/module_record_add', $data);
    }
    
    public function save_record($hash) {
        $id = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $id])->row();
        $fields = json_decode($module->fields);
        $data = [];
        
        foreach ($fields as $f) {
            if ($f->type == 'file' && !empty($_FILES[$f->name]['name'])) {
                $path = './assets/front/images/';
                @mkdir($path, 0777, true);
                $filename = time().'_'.$_FILES[$f->name]['name'];
                move_uploaded_file($_FILES[$f->name]['tmp_name'], $path.$filename);
                $data[$f->name] = $filename;
            } elseif ($f->type == 'gallery') {
                $data[$f->name] = $this->_handle_gallery_upload($f->name);
            } elseif ($f->type == 'slug') {
                $slug_value = $this->input->post($f->name);
                $data[$f->name] = $this->_generate_unique_slug($slug_value, $module->table_name);
            } else {
                $data[$f->name] = $this->input->post($f->name);
            }
        }
        
        $data['status'] = 1;
        $this->db->insert($module->table_name, $data);
        redirect('admin/module/'.$hash);
    }
    
    public function edit_record($hash, $id) {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        if (!$module) show_404();
        $fields = json_decode($module->fields);
        $record = $this->db->get_where($module->table_name, ['id' => $id])->row();
        $data = compact('module', 'fields', 'record');
        $this->load->view('admin/module_record_edit', $data);
    }
    
   public function update_record($hash, $id)
    {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        if (!$module) show_404();
    
        $fields = json_decode($module->fields);
        $table  = $module->table_name;
        $existing = $this->db->get_where($table, ['id' => $id])->row_array();
    
        // 🔒 Build data safely (DO NOT use $_POST directly)
        $data = [];
    
        foreach ($fields as $f) {
    
            // FILE FIELD
            if ($f->type === 'file') {
                if (!empty($_FILES[$f->name]['name'])) {
                    $path = './assets/front/images/';
                    @mkdir($path, 0777, true);
    
                    $filename = time() . '_' . $_FILES[$f->name]['name'];
                    move_uploaded_file($_FILES[$f->name]['tmp_name'], $path . $filename);
    
                    // delete old file
                    if (!empty($existing[$f->name])) {
                        $old = $path . $existing[$f->name];
                        if (file_exists($old)) @unlink($old);
                    }
    
                    $data[$f->name] = $filename;
                }
            }
    
            // GALLERY FIELD
            elseif ($f->type === 'gallery') {
                $new_images = $this->_handle_gallery_upload($f->name);
                $existing_images = $existing[$f->name] ?? '[]';
    
                $data[$f->name] = $this->_merge_gallery_images(
                    $existing_images,
                    $new_images,
                    $this->input->post($f->name . '_existing') // helper input
                );
            }
    
            // SLUG FIELD
            elseif ($f->type === 'slug') {
                $slug_value = $this->input->post($f->name);
                if ($slug_value !== $existing[$f->name]) {
                    $data[$f->name] = $this->_generate_unique_slug($slug_value, $table, $id);
                }
            }
    
            // NORMAL FIELDS
            else {
                if ($this->input->post($f->name) !== null) {
                    $data[$f->name] = $this->input->post($f->name);
                }
            }
        }
    
        // ✅ Safe update (only valid columns)
        $this->db->update($table, $data, ['id' => $id]);
    
        redirect('admin/module/' . $hash);
    }

    
    public function delete_record($hash, $id) {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        $this->db->delete($module->table_name, ['id' => $id]);
        redirect('admin/module/'.$hash);
    }
    
    public function activate_record($hash, $id) {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        $this->db->update($module->table_name, ['status' => 1], ['id' => $id]);
        redirect('admin/module/'.$hash);
    }
    
    public function deactivate_record($hash, $id) {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        $this->db->update($module->table_name, ['status' => 0], ['id' => $id]);
        redirect('admin/module/'.$hash);
    }
    
    public function remove_file($hash, $id, $field)
    {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        if (!$module) show_404();
        $record = $this->db->get_where($module->table_name, ['id' => $id])->row_array();
        if (!empty($record[$field])) {
            $path = './assets/front/images/' . $record[$field];
            if (file_exists($path)) @unlink($path);
            $this->db->query("UPDATE {$module->table_name} SET `$field` = NULL WHERE id = $id");
        }
        echo "done";
    }
    
    public function remove_gallery_image($hash, $id, $field, $filename)
    {
        $mid = $this->_decode($hash);
        $module = $this->db->get_where('modules', ['id' => $mid])->row();
        if (!$module) show_404();
        
        $record = $this->db->get_where($module->table_name, ['id' => $id])->row_array();
        if (!empty($record[$field])) {
            $images = json_decode($record[$field], true);
            $key = array_search($filename, $images);
            if ($key !== false) {
                unset($images[$key]);
                $images = array_values($images);
                $path = './assets/front/images/' . $filename;
                if (file_exists($path)) @unlink($path);
                $this->db->update($module->table_name, [$field => json_encode($images)], ['id' => $id]);
            }
        }
        echo json_encode(['success' => true]);
    }
    
    private function _handle_gallery_upload($field_name)
    {
        if (empty($_FILES[$field_name]['name'][0])) {
            return '[]';
        }
        
        $path = './assets/front/images/';
        @mkdir($path, 0777, true);
        $uploaded_files = [];
        
        $file_count = count($_FILES[$field_name]['name']);
        for ($i = 0; $i < $file_count; $i++) {
            if (!empty($_FILES[$field_name]['name'][$i])) {
                $filename = time().'_'.$i.'_'.$_FILES[$field_name]['name'][$i];
                if (move_uploaded_file($_FILES[$field_name]['tmp_name'][$i], $path.$filename)) {
                    $uploaded_files[] = $filename;
                }
            }
        }
        
        return json_encode($uploaded_files);
    }
    
    private function _merge_gallery_images($existing_json, $new_json, $existing_order)
    {
        $existing = json_decode($existing_json, true) ?: [];
        $new = json_decode($new_json, true) ?: [];
        
        if (!empty($existing_order)) {
            $ordered = json_decode($existing_order, true);
            if (is_array($ordered)) {
                $existing = $ordered;
            }
        }
        
        $merged = array_merge($existing, $new);
        return json_encode($merged);
    }
    
    private function _generate_unique_slug($slug, $table, $exclude_id = null)
    {
        $slug = strtolower(trim($slug));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        $original_slug = $slug;
        $counter = 1;
        
        while (true) {
            $query = $this->db->where('slug', $slug);
            if ($exclude_id) {
                $query->where('id !=', $exclude_id);
            }
            $exists = $query->get($table)->num_rows();
            
            if ($exists == 0) {
                break;
            }
            
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    private function _sync_table_structure($table, $fields) {
        if (!$this->db->table_exists($table)) return;
        $existing = $this->db->list_fields($table);
        foreach ($fields as $f) {
            if (!in_array($f->name, $existing)) {
                $this->db->query("ALTER TABLE `$table` ADD `{$f->name}` TEXT");
            }
        }
    }
    
    private function _create_table_if_not_exists($table, $fields) {
        if ($this->db->table_exists($table)) return;
        $table = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower($table));
        $sql = "CREATE TABLE `$table` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `status` TINYINT(1) NOT NULL DEFAULT 1,
            `slug` TEXT,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP";
        foreach ($fields as $f) {
            switch ($f->type) {
                case 'number':
                    $type = 'DECIMAL(10,2)';
                    break;
                case 'file':
                    $type = 'VARCHAR(255)';
                    break;
                case 'gallery':
                    $type = 'TEXT';
                    break;
                case 'slug':
                    $type = 'VARCHAR(255) UNIQUE';
                    break;
                case 'relation':
                    $type = 'INT';
                    break;
                default:
                    $type = 'TEXT';
            }
            $sql .= ", `{$f->name}` $type";
        }
        $sql .= ")";
        $this->db->query($sql);
    }
    
    private function _decode($hash) {
        return $this->hashids_lib->decode($hash) ?: 0;
    }
    
    public function globalsettings()
    {
        $this->load->view('admin/globalsettings', $this->Global);
    }
    
    public function editsettings()
    {
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $value = $_POST['value'];
            $this->Global_model->editsettings($name, $value);
        }
        redirect('admin/globalsettings');
    }
    
    public function change_password()
    {
        $this->load->view('admin/change-password');
    }
}