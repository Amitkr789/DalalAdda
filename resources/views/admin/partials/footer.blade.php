{{-- ══════════════════════════════════════════════════
     CLEAR CACHE MODAL
     ══════════════════════════════════════════════════ --}}
<div class="modal fade" id="clearCacheModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content" style="
      border:1px solid #E6E2D8; border-radius:16px;
      box-shadow:0 24px 60px -10px rgba(27,29,36,.25);
      overflow:hidden; font-family:'Inter',sans-serif;
    ">

      {{-- Header --}}
      <div class="modal-header" style="
        background:#1B1D24; border:none;
        padding:18px 24px; display:flex;
        align-items:center; justify-content:space-between;
      ">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="
            width:34px;height:34px;border-radius:8px;
            background:rgba(255,90,54,.18);
            display:flex;align-items:center;justify-content:center;
          ">
            <i class="ti ti-refresh" style="color:#FF5A36;font-size:17px;"></i>
          </div>
          <div>
            <h5 style="
              font-family:'Space Grotesk',sans-serif;
              font-weight:700; font-size:1rem;
              color:#fff; margin:0;
            ">Clear Application Cache</h5>
            <span style="font-size:.72rem;color:#9C9D95;">Runs artisan cache:clear commands</span>
          </div>
        </div>
        <button type="button" data-bs-dismiss="modal" style="
          width:30px;height:30px;border-radius:50%;
          background:rgba(255,255,255,.08);border:none;
          color:#fff;font-size:18px;line-height:1;
          display:flex;align-items:center;justify-content:center;
          cursor:pointer;
        ">&times;</button>
      </div>

      {{-- Body --}}
      <div class="modal-body" style="padding:20px 24px;background:#F7F6F2;">
        <p style="font-size:.82rem;color:#5B5E68;margin-bottom:16px;">
          This will clear config, application, route and view cache.
        </p>

        <ul class="list-unstyled mb-0" id="cacheStepsList">
          @foreach([
            ['config', 'ti-settings',  'Config Cache'],
            ['cache',  'ti-database',  'Application Cache'],
            ['route',  'ti-route',     'Route Cache'],
            ['view',   'ti-file',      'View Cache'],
          ] as [$type, $icon, $label])
          <li data-type="{{ $type }}" style="
            display:flex;align-items:center;justify-content:space-between;
            background:#fff; border:1px solid #E6E2D8; border-radius:9px;
            padding:11px 14px; margin-bottom:8px; transition:border-color .15s;
          ">
            <span style="display:flex;align-items:center;gap:10px;font-size:.84rem;color:#1B1D24;font-weight:500;">
              <i class="ti {{ $icon }}" style="font-size:15px;color:#9C9D95;width:18px;text-align:center;"></i>
              {{ $label }}
            </span>
            <span class="status-icon" style="font-size:.8rem;color:#9C9D95;font-weight:600;">—</span>
          </li>
          @endforeach
        </ul>
      </div>

      {{-- Footer --}}
      <div class="modal-footer" style="
        background:#F7F6F2; border-top:1px solid #E6E2D8;
        padding:14px 24px; display:flex; gap:10px;
      ">
        <button type="button" data-bs-dismiss="modal" style="
          flex:1; padding:10px; border-radius:8px;
          border:1px solid #E6E2D8; background:#fff;
          color:#5B5E68; font-size:.84rem; font-weight:500;
          cursor:pointer; transition:border-color .15s;
          font-family:'Inter',sans-serif;
        ">Cancel</button>
        <button type="button" id="startClearCacheBtn" style="
          flex:2; padding:10px; border-radius:8px;
          border:none; background:#1B1D24;
          color:#fff; font-size:.84rem; font-weight:600;
          cursor:pointer; transition:background .15s;
          font-family:'Inter',sans-serif; display:flex;
          align-items:center; justify-content:center; gap:8px;
        ">
          <i class="ti ti-refresh" style="font-size:15px;"></i>
          <span id="startBtnText">Start Clearing</span>
        </button>
      </div>

    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════
     FOOTER
     ══════════════════════════════════════════════════ --}}
<footer class="pc-footer" style="
  background:#F7F6F2;
  border-top:1px solid #E6E2D8;
  font-family:'Inter',system-ui,sans-serif;
">
  <div class="footer-wrapper container-fluid">
    <div class="row align-items-center" style="padding:14px 0;">
      <div class="col-sm-6">
        <p class="m-0" style="font-size:.78rem;color:#9C9D95;">
          © {{ date('Y') }} All Rights Reserved.
          <span style="margin:0 6px;color:#E6E2D8;">·</span>
          <span style="color:#5B5E68;">Admin Panel</span>
        </p>
      </div>
      <div class="col-sm-6 text-sm-end">
        <p class="m-0" style="font-size:.75rem;color:#C8C6BF;">
          v1.0.0
        </p>
      </div>
    </div>
  </div>
</footer>

{{-- UPLOAD / PAGE LOADER --}}
<div class="upload-loader">
  <div style="
    background:#fff; border-radius:14px;
    padding:28px 36px; text-align:center;
    box-shadow:0 20px 50px rgba(27,29,36,.3);
  ">
    <div class="spinner-border" style="
      color:#FF5A36; width:2.4rem; height:2.4rem;
      border-width:3px;
    "></div>
    <p style="
      margin:14px 0 0; font-size:.85rem; font-weight:600;
      color:#1B1D24; font-family:'Inter',sans-serif;
    ">Please wait…</p>
  </div>
</div>

<style>
.upload-loader{
  position:fixed; inset:0;
  background:rgba(27,29,36,0.45);
  backdrop-filter:blur(3px);
  z-index:999999; display:none;
  align-items:center; justify-content:center;
}
</style>

<script>
$(document).ready(function () {

  /* open modal */
  $('#openClearCacheModal').on('click', function (e) {
    e.preventDefault();

    /* reset state */
    $('#cacheStepsList li').each(function () {
      $(this).css('border-color','#E6E2D8');
      $(this).find('.status-icon')
        .html('—').css('color','#9C9D95');
    });
    $('#startClearCacheBtn').prop('disabled', false)
      .css('background','#1B1D24');
    $('#startBtnText').text('Start Clearing');
    $('#startClearCacheBtn i').css('animation','none');

    new bootstrap.Modal(document.getElementById('clearCacheModal')).show();
  });

  /* run steps */
  $('#startClearCacheBtn').on('click', function () {
    const $btn = $(this);
    $btn.prop('disabled', true).css('background','#5B5E68');
    $('#startBtnText').html('Clearing…');

    const steps = ['config', 'cache', 'route', 'view'];
    let index = 0;

    function runStep() {
      if (index >= steps.length) {
        $('#startBtnText').text('Done ✓');
        $btn.css('background','#1F7A54');
        return;
      }

      const type = steps[index];
      const $li  = $('#cacheStepsList li[data-type="' + type + '"]');

      $li.css('border-color','#F3E3B8');
      $li.find('.status-icon').html(
        '<span class="spinner-border spinner-border-sm" style="color:#9A7B12;border-width:2px;"></span>'
      ).css('color','#9A7B12');

      $.ajax({
        url: '/admin/system/clear-cache/' + type,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
          if (res.status) {
            $li.css('border-color','#BFE6D2');
            $li.find('.status-icon')
              .html('<i class="ti ti-check" style="font-size:15px;"></i>')
              .css('color','#1F7A54');
          } else {
            $li.css('border-color','#EFDAD1');
            $li.find('.status-icon')
              .html('<i class="ti ti-x" style="font-size:15px;"></i>')
              .css('color','#AD4224');
          }
        },
        error: function () {
          $li.css('border-color','#EFDAD1');
          $li.find('.status-icon')
            .html('<i class="ti ti-x" style="font-size:15px;"></i>')
            .css('color','#AD4224');
        },
        complete: function () {
          index++;
          setTimeout(runStep, 380);
        }
      });
    }

    runStep();
  });

});
</script>