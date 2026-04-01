<?php $this->load->view('admin/head'); ?>
<?php $this->load->view('admin/header'); ?>

<style>
.gallery-dropzone {
  border: 2px dashed #ccc;
  border-radius: 8px;
  padding: 30px;
  text-align: center;
  background: #f8f9fa;
  cursor: pointer;
  transition: all 0.3s;
}
.gallery-dropzone:hover {
  border-color: #5e72e4;
  background: #f0f2ff;
}
.gallery-dropzone.drag-over {
  border-color: #5e72e4;
  background: #e3e7ff;
}
.gallery-preview {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  margin-top: 15px;
}
.gallery-item {
  position: relative;
  width: 120px;
  height: 120px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  cursor: move;
}
.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.gallery-item .remove-btn {
  position: absolute;
  top: 5px;
  right: 5px;
  background: rgba(255,255,255,0.9);
  border: none;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  cursor: pointer;
  color: #e74c3c;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}
.gallery-item .remove-btn:hover {
  background: #e74c3c;
  color: white;
  transform: scale(1.1);
}
.slug-input {
  font-family: monospace;
  color: #2c3e50;
}
.slug-preview {
  margin-top: 5px;
  padding: 8px 12px;
  background: #e8f5e9;
  border-radius: 4px;
  font-size: 13px;
  color: #2e7d32;
  font-family: monospace;
}
</style>

<div class="container-fluid py-4 mt-5">
  <div class="card">
    <div class="card-header p-0 position-relative mt-n5 mx-3 z-index-2">
      <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
        <center>
          <h5 class="font-weight-bolder text-white">Edit <?= htmlspecialchars($module->name) ?></h5>
        </center>
      </div>
    </div>

    <div class="card-body">
      <form method="POST" action="<?= base_url('admin/update_record/'.$module->hash.'/'.$record->id) ?>" 
            enctype="multipart/form-data" id="recordForm">
        <div class="row">
          <?php foreach ($fields as $f): ?>
            <div class="col-md-12 mb-3">
              <label for="<?= $f->name ?>" class="form-label"><?= htmlspecialchars($f->label) ?></label>

              <?php if ($f->type == 'textarea'): ?>
                <textarea name="<?= $f->name ?>" class="form-control"><?= htmlspecialchars($record->{$f->name}) ?></textarea>

              <?php elseif ($f->type == 'file'): ?>
                <div class="input-group input-group-static m-2">
                  <?php if (!empty($record->{$f->name})): ?>
                    <div class="input-group input-group-static m-2">
                      <embed src="<?= base_url('assets/front/images/'.$record->{$f->name}) ?>" height="60" class="rounded shadow-sm border">
                    </div>
                    <div class="btn btn-primary m-2" style="border-radius:0.5rem" onclick="removeFile('<?= $f->name ?>', <?= $record->id ?>)">Remove Image</div>
                  <?php else: ?>
                    <div class="input-group input-group-static m-2">
                      <input type="file" name="<?= $f->name ?>" accept="image/*" />
                    </div>
                  <?php endif; ?>
                </div>

              <?php elseif ($f->type == 'gallery'): ?>
                <div class="gallery-wrapper" data-field="<?= $f->name ?>">
                  <div class="gallery-preview" id="preview_<?= $f->name ?>">
                    <?php 
                      $images = !empty($record->{$f->name}) ? json_decode($record->{$f->name}, true) : [];
                      if (is_array($images)):
                        foreach ($images as $img): 
                    ?>
                      <div class="gallery-item" data-filename="<?= htmlspecialchars($img) ?>">
                        <img src="<?= base_url('assets/front/images/'.$img) ?>" alt="Gallery Image">
                        <button type="button" class="remove-btn" 
                                onclick="removeGalleryImage('<?= $f->name ?>', '<?= htmlspecialchars($img) ?>')">×</button>
                      </div>
                    <?php 
                        endforeach;
                      endif;
                    ?>
                  </div>
                  
                  <div class="gallery-dropzone mt-3" id="dropzone_<?= $f->name ?>">
                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                    <p class="mb-2">Drag & drop images here or click to browse</p>
                    <p class="text-muted small">Add more images to gallery</p>
                    <input type="file" name="<?= $f->name ?>[]" class="gallery-input" 
                           id="<?= $f->name ?>" multiple accept="image/*" style="display:none;">
                  </div>
                  
                  <input type="hidden" name="<?= $f->name ?>_existing" id="<?= $f->name ?>_existing">
                </div>

              <?php elseif ($f->type == 'slug'): ?>
                <input type="text" name="<?= $f->name ?>" class="form-control slug-input" 
                       value="<?= htmlspecialchars($record->{$f->name}) ?>"
                       data-slug-field="true" data-original="<?= htmlspecialchars($record->{$f->name}) ?>">
                <div class="slug-preview" id="slug_preview_<?= $f->name ?>" style="display:none;">
                  URL: <span class="slug-value"></span>
                </div>

              <?php elseif ($f->type == 'relation'): ?>
                <?php
                  $relMod = $this->db->get_where('modules', ['name' => $f->relation_module])->row();
                  $relData = $this->db->get($relMod->table_name)->result();
                ?>
                <select name="<?= $f->name ?>" class="form-control">
                  <option value="">Select <?= htmlspecialchars($f->label) ?></option>
                  <?php foreach ($relData as $rd): ?>
                    <option value="<?= $rd->id ?>" <?= $rd->id == $record->{$f->name} ? 'selected' : '' ?>>
                      <?= htmlspecialchars($rd->{$f->relation_field}) ?>
                    </option>
                  <?php endforeach; ?>
                </select>

              <?php else: ?>
                <input type="<?= $f->type ?>" name="<?= $f->name ?>" class="form-control" 
                       value="<?= htmlspecialchars($record->{$f->name}) ?>">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="text-end mt-4">
          <a href="<?= base_url('admin/module/'.$module->hash) ?>" class="btn btn-outline-secondary me-2">Cancel</a>
          <button type="submit" class="btn bg-gradient-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
$(document).ready(function() {
  // Initialize CKEditor
  CKEDITOR.replaceAll(function (textarea, config) {
    config.width = '100%';
  });

  // Slug field handler
  $('[data-slug-field="true"]').on('input', function() {
    const input = $(this).val();
    const original = $(this).data('original');
    const slug = generateSlug(input);
    const preview = $(this).siblings('.slug-preview');
    
    if (slug && slug !== original) {
      preview.show().find('.slug-value').text(slug);
      $(this).val(slug);
    } else if (slug === original) {
      preview.hide();
    }
  });

  function generateSlug(text) {
    return text
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9-]/g, '-')
      .replace(/-+/g, '-')
      .replace(/^-|-$/g, '');
  }

  // Gallery handlers
  $('.gallery-wrapper').each(function() {
    const wrapper = $(this);
    const fieldName = wrapper.data('field');
    const preview = $('#preview_' + fieldName);
    const dropzone = $('#dropzone_' + fieldName);
    const input = dropzone.find('.gallery-input');
    const existingInput = $('#' + fieldName + '_existing');

    // Initialize sortable
    if (preview.length) {
      new Sortable(preview[0], {
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd: function() {
          updateExistingOrder();
        }
      });
    }

    // Update existing images order
    function updateExistingOrder() {
      const order = [];
      preview.find('.gallery-item').each(function() {
        const filename = $(this).data('filename');
        if (filename) order.push(filename);
      });
      existingInput.val(JSON.stringify(order));
    }

    // Initial order
    updateExistingOrder();

    // Click to browse
    dropzone.on('click', function() {
      input.click();
    });

    // File input change
    input.on('change', function(e) {
      handleFiles(e.target.files, preview);
    });

    // Drag and drop
    dropzone.on('dragover', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).addClass('drag-over');
    });

    dropzone.on('dragleave', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).removeClass('drag-over');
    });

    dropzone.on('drop', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).removeClass('drag-over');
      
      const files = e.originalEvent.dataTransfer.files;
      handleFiles(files, preview);
      
      const dt = new DataTransfer();
      Array.from(files).forEach(file => dt.items.add(file));
      input[0].files = dt.files;
    });

    function handleFiles(files, preview) {
      Array.from(files).forEach(file => {
        if (file.type.startsWith('image/')) {
          const reader = new FileReader();
          reader.onload = function(e) {
            const item = $(`
              <div class="gallery-item">
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="remove-btn" title="Remove">×</button>
              </div>
            `);
            
            item.find('.remove-btn').on('click', function() {
              item.remove();
              updateExistingOrder();
            });
            
            preview.append(item);
            updateExistingOrder();
          };
          reader.readAsDataURL(file);
        }
      });
    }
  });

  // Single file remove
  window.removeFile = function(field, id) {
    if (!confirm("Are you sure you want to remove this image?")) return;
    $.ajax({
      url: "<?= base_url('admin/remove_file/'.$module->hash) ?>/" + id + "/" + field,
      type: "POST",
      success: function(result) {
        if (result.trim() === "done") {
          location.reload();
        }
      }
    });
  };

  // Gallery image remove
  window.removeGalleryImage = function(field, filename) {
    if (!confirm("Remove this image from gallery?")) return;
    
    $.ajax({
      url: "<?= base_url('admin/remove_gallery_image/'.$module->hash.'/'.$record->id) ?>/" + field + "/" + filename,
      type: "POST",
      dataType: 'json',
      success: function(result) {
        if (result.success) {
          $('[data-filename="' + filename + '"]').remove();
          location.reload();
        }
      }
    });
  };
});
</script>

<?php $this->load->view('admin/footer'); ?>