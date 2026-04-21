<?php
$page_title = 'Gallery';
include('header.php');
include('session.php');

$stats = fetch_member_stats($conn, $session_id);
$statement = $conn->prepare('SELECT photos_id, location, created_at FROM photos WHERE member_id = ? ORDER BY photos_id DESC');
$statement->execute(array($session_id));
$photos = $statement->fetchAll();
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Personal Media Space</span>
          <h1 class="hero-title">Manage a cleaner, more visual gallery for your intranet profile.</h1>
          <p class="hero-copy">Use your gallery for profile-adjacent images, reference visuals, and lightweight internal assets.</p>
        </div>
        <div class="hero-stat-panel">
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Total photos</span>
              <span class="metric-card-icon"><?php echo app_icon('picture'); ?></span>
            </div>
            <strong><?php echo (int) $stats['photos']; ?></strong>
            <p>In gallery</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Profile photo</span>
              <span class="metric-card-icon"><?php echo app_icon('camera'); ?></span>
            </div>
            <strong>Active</strong>
            <p>Separate module</p>
          </article>
        </div>
      </div>
    </section>

    <div class="page-grid page-grid--split">
      <section class="surface-card">
        <div class="section-heading">
          <div>
            <h2>Upload a new gallery image</h2>
            <p>Add JPG, PNG, or GIF files up to 2 MB.</p>
          </div>
        </div>
        <?php render_flash('photo_success', 'success'); ?>
        <?php render_flash('photo_error', 'danger'); ?>
        <form method="post" action="upload_photo.php" enctype="multipart/form-data">
          <?php echo csrf_input(); ?>
          <div class="field-group">
            <label for="gallery-image">Choose image</label>
            <input id="gallery-image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" required>
            <p class="helper-text">Add a few clear visuals so your profile and gallery feel active, recognizable, and easier to browse.</p>
          </div>
          <div class="hero-actions hero-actions--md">
            <button type="submit" name="submit" class="btn btn-success"><?php echo app_icon('upload'); ?> Upload image</button>
          </div>
        </form>
      </section>

      <section class="surface-card">
        <div class="section-heading">
          <div>
            <h2>Gallery guidance</h2>
            <p>Keep uploads relevant, lightweight, and easy to manage across the workspace.</p>
          </div>
        </div>
        <div class="detail-grid">
          <article class="detail-card">
            <span>Best use</span>
            <p>Store profile-adjacent images, reference shots, or internal snapshots.</p>
          </article>
          <article class="detail-card">
            <span>Visibility</span>
            <p>Helps your profile feel complete and keeps visual context available in one personal area.</p>
          </article>
          <article class="detail-card">
            <span>Formats</span>
            <strong>JPG, PNG, GIF</strong>
          </article>
          <article class="detail-card">
            <span>Storage</span>
            <strong>Local filesystem + database records</strong>
          </article>
        </div>
      </section>
    </div>

    <section class="surface-card">
      <div class="section-heading">
        <div>
          <h2>Your gallery</h2>
          <p>Compact thumbnails with a full viewer for inspecting images without overwhelming the page layout.</p>
        </div>
      </div>
      <?php if (!$photos) { ?>
        <div class="empty-state">
          <h3>Your gallery is empty</h3>
          <p>Upload the first image to turn this into a usable personal media area.</p>
        </div>
      <?php } else { ?>
        <div class="gallery-grid">
          <?php foreach ($photos as $index => $row) { ?>
            <?php $resolvedPhotoPath = resolve_gallery_path($row['location']); ?>
            <article class="photo-card">
              <button
                type="button"
                class="photo-view-trigger"
                data-gallery-item
                data-gallery-index="<?php echo (int) $index; ?>"
                data-gallery-src="<?php echo h($resolvedPhotoPath); ?>"
                data-gallery-alt="Gallery image <?php echo (int) $index + 1; ?>"
                data-gallery-title="Image <?php echo str_pad((string) ((int) $index + 1), 2, '0', STR_PAD_LEFT); ?>"
                data-gallery-caption="Added <?php echo h(format_datetime($row['created_at'])); ?>"
              >
                <div class="photo-frame">
                  <img src="<?php echo h($resolvedPhotoPath); ?>" alt="Gallery item">
                </div>
              </button>
              <div class="photo-meta">
                <div class="photo-caption">
                  <strong>Image <?php echo str_pad((string) ((int) $index + 1), 2, '0', STR_PAD_LEFT); ?></strong>
                  <span><?php echo h(format_message_timestamp_short($row['created_at'])); ?></span>
                </div>
                <div class="photo-actions">
                  <button type="button" class="btn-secondary-solid btn-photo-open" data-gallery-open="<?php echo (int) $index; ?>">View</button>
                  <form method="post" action="delete_photos.php">
                    <?php echo csrf_input(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $row['photos_id']; ?>">
                    <button type="submit" class="btn btn-danger"><?php echo app_icon('remove'); ?> Delete</button>
                  </form>
                </div>
              </div>
            </article>
          <?php } ?>
        </div>

        <div class="gallery-lightbox" id="gallery-lightbox" hidden aria-hidden="true">
          <div class="gallery-lightbox-backdrop" data-lightbox-close></div>
          <div class="gallery-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Gallery viewer">
            <div class="gallery-lightbox-topbar">
              <div class="gallery-lightbox-copy">
                <strong id="gallery-lightbox-title">Image</strong>
                <span id="gallery-lightbox-caption">Use buttons, arrow keys, wheel, swipe, pinch, or double click to inspect the image.</span>
              </div>
              <div class="gallery-lightbox-toolbar">
                <span class="gallery-lightbox-info" id="gallery-lightbox-position">1 / 1</span>
                <span class="gallery-lightbox-info" id="gallery-lightbox-zoom">100%</span>
                <button type="button" class="gallery-tool-button" data-gallery-prev>Prev</button>
                <button type="button" class="gallery-tool-button" data-gallery-next>Next</button>
                <button type="button" class="gallery-tool-button" data-gallery-zoom-out>Zoom out</button>
                <button type="button" class="gallery-tool-button" data-gallery-zoom-reset>Reset</button>
                <button type="button" class="gallery-tool-button" data-gallery-zoom-in>Zoom in</button>
                <button type="button" class="gallery-tool-button gallery-tool-button--close" data-lightbox-close>Close</button>
              </div>
            </div>
            <div class="gallery-lightbox-stage" id="gallery-lightbox-stage">
              <img id="gallery-lightbox-image" src="" alt="">
            </div>
          </div>
        </div>
      <?php } ?>
    </section>
  </div>
</main>
<?php include('footer.php'); ?>
<?php if ($photos) { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var items = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-item]'));
  var openButtons = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-open]'));
  var lightbox = document.getElementById('gallery-lightbox');
  var image = document.getElementById('gallery-lightbox-image');
  var title = document.getElementById('gallery-lightbox-title');
  var caption = document.getElementById('gallery-lightbox-caption');
  var position = document.getElementById('gallery-lightbox-position');
  var zoomReadout = document.getElementById('gallery-lightbox-zoom');
  var stage = document.getElementById('gallery-lightbox-stage');
  var closeButtons = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-close]'));
  var prevButton = document.querySelector('[data-gallery-prev]');
  var nextButton = document.querySelector('[data-gallery-next]');
  var zoomInButton = document.querySelector('[data-gallery-zoom-in]');
  var zoomOutButton = document.querySelector('[data-gallery-zoom-out]');
  var zoomResetButton = document.querySelector('[data-gallery-zoom-reset]');

  if (!lightbox || !image || !stage || items.length === 0) {
    return;
  }

  var state = {
    index: 0,
    scale: 1,
    translateX: 0,
    translateY: 0,
    pointers: {},
    dragging: false,
    swipeTracking: false,
    pinchDistance: 0,
    pinchStartScale: 1,
    startX: 0,
    startY: 0,
    originX: 0,
    originY: 0
  };

  var clamp = function (value, min, max) {
    return Math.min(max, Math.max(min, value));
  };

  var pointerKeys = function () {
    return Object.keys(state.pointers);
  };

  var pointerCount = function () {
    return pointerKeys().length;
  };

  var distanceBetweenPointers = function () {
    var keys = pointerKeys();

    if (keys.length < 2) {
      return 0;
    }

    var first = state.pointers[keys[0]];
    var second = state.pointers[keys[1]];
    var deltaX = second.x - first.x;
    var deltaY = second.y - first.y;

    return Math.sqrt((deltaX * deltaX) + (deltaY * deltaY));
  };

  var applyTransform = function () {
    image.style.transform = 'translate(' + state.translateX + 'px, ' + state.translateY + 'px) scale(' + state.scale + ')';
    stage.classList.toggle('is-zoomed', state.scale > 1);

    if (zoomReadout) {
      zoomReadout.textContent = Math.round(state.scale * 100) + '%';
    }
  };

  var resetView = function () {
    state.scale = 1;
    state.translateX = 0;
    state.translateY = 0;
    state.pointers = {};
    state.dragging = false;
    state.swipeTracking = false;
    state.pinchDistance = 0;
    state.pinchStartScale = 1;
    applyTransform();
  };

  var render = function () {
    var current = items[state.index];

    if (!current) {
      return;
    }

    image.src = current.getAttribute('data-gallery-src') || '';
    image.alt = current.getAttribute('data-gallery-alt') || 'Gallery image';
    title.textContent = current.getAttribute('data-gallery-title') || 'Image';
    caption.textContent = current.getAttribute('data-gallery-caption') || '';

    if (position) {
      position.textContent = (state.index + 1) + ' / ' + items.length;
    }

    resetView();

    if (prevButton) {
      prevButton.disabled = items.length < 2;
    }

    if (nextButton) {
      nextButton.disabled = items.length < 2;
    }
  };

  var open = function (index) {
    state.index = clamp(index, 0, items.length - 1);
    lightbox.hidden = false;
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.classList.add('gallery-lightbox-open');
    render();
  };

  var close = function () {
    lightbox.hidden = true;
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('gallery-lightbox-open');
    resetView();
  };

  var step = function (direction) {
    if (items.length < 2) {
      return;
    }

    state.index = (state.index + direction + items.length) % items.length;
    render();
  };

  var zoomBy = function (delta) {
    state.scale = clamp(Math.round((state.scale + delta) * 100) / 100, 1, 4);

    if (state.scale === 1) {
      state.translateX = 0;
      state.translateY = 0;
    }

    applyTransform();
  };

  var rememberPointer = function (event) {
    state.pointers[event.pointerId] = {
      x: event.clientX,
      y: event.clientY
    };
  };

  var forgetPointer = function (event) {
    delete state.pointers[event.pointerId];
  };

  items.forEach(function (item, index) {
    item.addEventListener('click', function () {
      open(index);
    });
  });

  openButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var index = parseInt(button.getAttribute('data-gallery-open') || '0', 10);
      open(index);
    });
  });

  closeButtons.forEach(function (button) {
    button.addEventListener('click', close);
  });

  if (prevButton) {
    prevButton.addEventListener('click', function () {
      step(-1);
    });
  }

  if (nextButton) {
    nextButton.addEventListener('click', function () {
      step(1);
    });
  }

  if (zoomInButton) {
    zoomInButton.addEventListener('click', function () {
      zoomBy(0.25);
    });
  }

  if (zoomOutButton) {
    zoomOutButton.addEventListener('click', function () {
      zoomBy(-0.25);
    });
  }

  if (zoomResetButton) {
    zoomResetButton.addEventListener('click', resetView);
  }

  stage.addEventListener('wheel', function (event) {
    event.preventDefault();
    zoomBy(event.deltaY < 0 ? 0.18 : -0.18);
  }, { passive: false });

  image.addEventListener('dblclick', function () {
    if (state.scale > 1) {
      resetView();
    } else {
      state.scale = 2;
      applyTransform();
    }
  });

  stage.addEventListener('pointerdown', function (event) {
    rememberPointer(event);
    state.startX = event.clientX;
    state.startY = event.clientY;
    state.originX = state.translateX;
    state.originY = state.translateY;
    state.dragging = state.scale > 1 && pointerCount() === 1;
    state.swipeTracking = state.scale === 1 && pointerCount() === 1;

    if (pointerCount() >= 2) {
      state.dragging = false;
      state.swipeTracking = false;
      state.pinchDistance = distanceBetweenPointers();
      state.pinchStartScale = state.scale;
    }

    if (typeof stage.setPointerCapture === 'function') {
      try {
        stage.setPointerCapture(event.pointerId);
      } catch (error) {
      }
    }
  });

  stage.addEventListener('pointermove', function (event) {
    if (!state.pointers[event.pointerId]) {
      return;
    }

    rememberPointer(event);

    if (pointerCount() >= 2) {
      var currentDistance = distanceBetweenPointers();

      if (state.pinchDistance > 0 && currentDistance > 0) {
        state.scale = clamp(Math.round((state.pinchStartScale * (currentDistance / state.pinchDistance)) * 100) / 100, 1, 4);

        if (state.scale === 1) {
          state.translateX = 0;
          state.translateY = 0;
        }

        applyTransform();
      }

      return;
    }

    if (state.dragging) {
      state.translateX = state.originX + (event.clientX - state.startX);
      state.translateY = state.originY + (event.clientY - state.startY);
      applyTransform();
    }
  });

  var stopDragging = function (event) {
    var deltaX = event.clientX - state.startX;
    var deltaY = event.clientY - state.startY;

    if (state.swipeTracking && state.scale === 1 && Math.abs(deltaX) > 60 && Math.abs(deltaY) < 50) {
      step(deltaX < 0 ? 1 : -1);
    }

    state.dragging = false;
    state.swipeTracking = false;
    forgetPointer(event);

    if (pointerCount() < 2) {
      state.pinchDistance = 0;
      state.pinchStartScale = state.scale;

      if (pointerCount() === 1 && state.scale > 1) {
        var remainingPointer = state.pointers[pointerKeys()[0]];

        if (remainingPointer) {
          state.startX = remainingPointer.x;
          state.startY = remainingPointer.y;
          state.originX = state.translateX;
          state.originY = state.translateY;
          state.dragging = true;
        }
      }
    }

    if (event && typeof stage.releasePointerCapture === 'function') {
      try {
        stage.releasePointerCapture(event.pointerId);
      } catch (error) {
      }
    }
  };

  stage.addEventListener('pointerup', stopDragging);
  stage.addEventListener('pointercancel', stopDragging);

  document.addEventListener('keydown', function (event) {
    if (lightbox.hidden) {
      return;
    }

    if (event.key === 'Escape') {
      close();
      return;
    }

    if (event.key === 'ArrowLeft') {
      step(-1);
      return;
    }

    if (event.key === 'ArrowRight') {
      step(1);
      return;
    }

    if (event.key === '+' || event.key === '=') {
      zoomBy(0.2);
      return;
    }

    if (event.key === '-') {
      zoomBy(-0.2);
      return;
    }

    if (event.key === '0') {
      resetView();
    }
  });
});
</script>
<?php } ?>
</body>
</html>
