/* BNS admin rich text editor + media picker.
 * Self-hosted, no dependencies. Progressive enhancement: any
 * <textarea data-rich> keeps working if this script fails to load. */
(function () {
  'use strict';

  /* ---------------------------------------------------------------- media */

  var BNSMedia = {
    _cb: null,
    _el: null,

    open: function (cb) {
      this._cb = cb;
      this._ensure();
      this._el.classList.add('open');
      document.body.style.overflow = 'hidden';
      this.load();
    },

    close: function () {
      if (this._el) this._el.classList.remove('open');
      document.body.style.overflow = '';
      this._cb = null;
    },

    pick: function (path) {
      var cb = this._cb;
      this.close();
      if (cb) cb(path);
    },

    _ensure: function () {
      if (this._el) return;
      var m = document.createElement('div');
      m.className = 'bns-media-modal';
      m.innerHTML =
        '<div class="bns-media-backdrop"></div>' +
        '<div class="bns-media-panel">' +
          '<div class="bns-media-head">' +
            '<h3><i class="fas fa-images"></i> Media Library</h3>' +
            '<button type="button" class="bns-media-x" aria-label="Close">&times;</button>' +
          '</div>' +
          '<div class="bns-media-upload">' +
            '<label class="abtn abtn-primary abtn-sm bns-media-uplabel">' +
              '<i class="fas fa-upload"></i> Upload image' +
              '<input type="file" accept="image/*" multiple hidden>' +
            '</label>' +
            '<span class="bns-media-status"></span>' +
          '</div>' +
          '<div class="bns-media-grid"><p class="bns-media-empty">Loading…</p></div>' +
        '</div>';
      document.body.appendChild(m);
      this._el = m;

      var self = this;
      m.querySelector('.bns-media-backdrop').addEventListener('click', function () { self.close(); });
      m.querySelector('.bns-media-x').addEventListener('click', function () { self.close(); });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && m.classList.contains('open')) self.close();
      });
      m.querySelector('input[type=file]').addEventListener('change', function () {
        self.upload(this.files);
        this.value = '';
      });
    },

    load: function () {
      var grid = this._el.querySelector('.bns-media-grid');
      var self = this;
      grid.innerHTML = '<p class="bns-media-empty">Loading…</p>';
      fetch('/admin/media/list.php', { credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (!data.items || !data.items.length) {
            grid.innerHTML = '<p class="bns-media-empty">No images yet. Upload one to get started.</p>';
            return;
          }
          grid.innerHTML = '';
          data.items.forEach(function (it) {
            var fig = document.createElement('button');
            fig.type = 'button';
            fig.className = 'bns-media-item';
            fig.title = it.original_name || it.filename;
            fig.innerHTML = '<img src="' + it.path + '" alt=""><span>' + (it.original_name || it.filename) + '</span>';
            fig.addEventListener('click', function () { self.pick(it.path); });
            grid.appendChild(fig);
          });
        })
        .catch(function () {
          grid.innerHTML = '<p class="bns-media-empty">Could not load the library.</p>';
        });
    },

    upload: function (files) {
      if (!files || !files.length) return;
      var status = this._el.querySelector('.bns-media-status');
      var self = this;
      var fd = new FormData();
      for (var i = 0; i < files.length; i++) fd.append('images[]', files[i]);
      var tok = document.querySelector('meta[name="csrf-token"]');
      if (tok) fd.append('csrf_token', tok.content);

      status.textContent = 'Uploading…';
      status.className = 'bns-media-status';
      fetch('/admin/media/upload.php', { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.errors && data.errors.length) {
            status.textContent = data.errors.join(' ');
            status.className = 'bns-media-status is-error';
          } else {
            status.textContent = data.uploaded + ' uploaded.';
            status.className = 'bns-media-status is-ok';
          }
          self.load();
        })
        .catch(function () {
          status.textContent = 'Upload failed.';
          status.className = 'bns-media-status is-error';
        });
    }
  };

  window.BNSMedia = BNSMedia;

  /* --------------------------------------------------------------- editor */

  var TOOLS = [
    { cmd: 'formatBlock', val: 'P',  label: 'P',  title: 'Paragraph', text: true },
    { cmd: 'formatBlock', val: 'H2', label: 'H2', title: 'Heading 2', text: true },
    { cmd: 'formatBlock', val: 'H3', label: 'H3', title: 'Heading 3', text: true },
    { sep: true },
    { cmd: 'bold',          icon: 'fa-bold',          title: 'Bold' },
    { cmd: 'italic',        icon: 'fa-italic',        title: 'Italic' },
    { cmd: 'underline',     icon: 'fa-underline',     title: 'Underline' },
    { cmd: 'strikeThrough', icon: 'fa-strikethrough', title: 'Strikethrough' },
    { sep: true },
    { cmd: 'insertUnorderedList', icon: 'fa-list-ul',    title: 'Bulleted list' },
    { cmd: 'insertOrderedList',   icon: 'fa-list-ol',    title: 'Numbered list' },
    { cmd: 'formatBlock', val: 'BLOCKQUOTE', icon: 'fa-quote-right', title: 'Quote' },
    { sep: true },
    { action: 'link',   icon: 'fa-link',        title: 'Insert link' },
    { cmd: 'unlink',    icon: 'fa-unlink',      title: 'Remove link' },
    { action: 'image',  icon: 'fa-image',       title: 'Insert image' },
    { sep: true },
    { cmd: 'removeFormat', icon: 'fa-eraser',   title: 'Clear formatting' },
    { cmd: 'undo',         icon: 'fa-rotate-left', title: 'Undo' },
    { cmd: 'redo',         icon: 'fa-rotate-right', title: 'Redo' },
    { sep: true },
    { action: 'source', icon: 'fa-code', title: 'Edit HTML source' }
  ];

  function build(textarea) {
    if (textarea.dataset.richReady) return;
    textarea.dataset.richReady = '1';

    var wrap = document.createElement('div');
    wrap.className = 'bns-rte';

    var bar = document.createElement('div');
    bar.className = 'bns-rte-bar';

    var area = document.createElement('div');
    area.className = 'bns-rte-area';
    area.contentEditable = 'true';
    area.innerHTML = textarea.value;
    if (textarea.rows) area.style.minHeight = (textarea.rows * 1.6) + 'em';

    textarea.parentNode.insertBefore(wrap, textarea);
    wrap.appendChild(bar);
    wrap.appendChild(area);
    wrap.appendChild(textarea);
    textarea.classList.add('bns-rte-source');
    textarea.style.display = 'none';

    var sourceMode = false;

    function sync() { if (!sourceMode) textarea.value = area.innerHTML; }

    TOOLS.forEach(function (t) {
      if (t.sep) {
        var s = document.createElement('span');
        s.className = 'bns-rte-sep';
        bar.appendChild(s);
        return;
      }
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'bns-rte-btn' + (t.text ? ' is-text' : '');
      b.title = t.title;
      b.innerHTML = t.icon ? '<i class="fas ' + t.icon + '"></i>' : t.label;
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () {
        if (t.action === 'source') {
          sourceMode = !sourceMode;
          if (sourceMode) {
            textarea.value = area.innerHTML;
            textarea.style.display = '';
            area.style.display = 'none';
            b.classList.add('is-on');
          } else {
            area.innerHTML = textarea.value;
            textarea.style.display = 'none';
            area.style.display = '';
            b.classList.remove('is-on');
          }
          return;
        }
        if (sourceMode) return;
        area.focus();
        if (t.action === 'link') {
          var url = window.prompt('Link URL', 'https://');
          if (url) document.execCommand('createLink', false, url);
        } else if (t.action === 'image') {
          BNSMedia.open(function (path) {
            area.focus();
            document.execCommand('insertHTML', false,
              '<img src="' + path + '" alt="" style="max-width:100%;height:auto;">');
            sync();
          });
        } else {
          document.execCommand(t.cmd, false, t.val ? '<' + t.val + '>' : null);
        }
        sync();
      });
      bar.appendChild(b);
    });

    area.addEventListener('input', sync);
    area.addEventListener('blur', sync);

    // Paste as plain text so Word/Docs styling never leaks into the page.
    area.addEventListener('paste', function (e) {
      e.preventDefault();
      var txt = (e.clipboardData || window.clipboardData).getData('text/plain');
      document.execCommand('insertText', false, txt);
      sync();
    });

    var form = textarea.closest('form');
    if (form) form.addEventListener('submit', sync);
  }

  /* --------------------------------------------------------- image fields */

  function wireImageField(field) {
    if (field.dataset.imgReady) return;
    field.dataset.imgReady = '1';

    var input   = field.querySelector('input[type=text], input[type=hidden]');
    var preview = field.querySelector('.bns-imgfield-preview');
    var choose  = field.querySelector('[data-action=choose]');
    var clear   = field.querySelector('[data-action=clear]');

    function render() {
      var v = input.value.trim();
      if (v) {
        preview.innerHTML = '<img src="' + v + '" alt="">';
        preview.classList.remove('is-empty');
      } else {
        preview.innerHTML = '<span>No image</span>';
        preview.classList.add('is-empty');
      }
    }

    choose.addEventListener('click', function () {
      BNSMedia.open(function (path) { input.value = path; render(); });
    });
    if (clear) clear.addEventListener('click', function () { input.value = ''; render(); });
    input.addEventListener('change', render);
    render();
  }

  /* ------------------------------------------------------------ repeaters */

  var newRowSeq = 0;

  function renumber(rep) {
    var items = rep.querySelectorAll('.bns-repeater-item');
    items.forEach(function (item, i) {
      var num = item.querySelector('.bns-repeater-title .num');
      if (num) num.textContent = i + 1;
    });
    var badge = rep.querySelector('.bns-repeater-count');
    if (badge) badge.textContent = items.length;

    var addBtn = rep.querySelector('[data-action=add-item]');
    if (addBtn) {
      var max = parseInt(rep.dataset.max || '50', 10);
      addBtn.disabled = items.length >= max;
      addBtn.title = addBtn.disabled ? 'Maximum of ' + max + ' reached' : '';
    }
  }

  function wireRepeater(rep) {
    if (rep.dataset.repReady) return;
    rep.dataset.repReady = '1';

    var list = rep.querySelector('.bns-repeater-items');
    var tpl  = rep.querySelector('[data-repeater-template]');

    rep.addEventListener('click', function (e) {
      var addBtn = e.target.closest('[data-action=add-item]');
      if (addBtn && rep.contains(addBtn)) {
        e.preventDefault();
        var max = parseInt(rep.dataset.max || '50', 10);
        if (list.querySelectorAll('.bns-repeater-item').length >= max) return;

        // Unique key per new row so PHP sees them as separate entries.
        var html = tpl.innerHTML.replace(/__IDX__/g, 'new_' + (++newRowSeq));
        var wrap = document.createElement('div');
        wrap.innerHTML = html.trim();
        var node = wrap.firstElementChild;
        list.appendChild(node);
        init(node);
        renumber(rep);
        node.scrollIntoView({ behavior: 'smooth', block: 'center' });
        var first = node.querySelector('input[type=text], textarea');
        if (first) first.focus();
        return;
      }

      var rmBtn = e.target.closest('[data-action=remove-item]');
      if (rmBtn && rep.contains(rmBtn)) {
        e.preventDefault();
        var item = rmBtn.closest('.bns-repeater-item');
        if (!item) return;
        var label = item.querySelector('input[type=text]');
        var name  = label && label.value ? '"' + label.value + '"' : 'this item';
        if (!window.confirm('Remove ' + name + ' from the page?\n\nIt is only removed when you press Save changes.')) return;
        item.remove();
        renumber(rep);
      }
    });

    renumber(rep);
  }

  /* ----------------------------------------------------------------- init */

  function init(root) {
    (root || document).querySelectorAll('textarea[data-rich]').forEach(build);
    (root || document).querySelectorAll('.bns-imgfield').forEach(wireImageField);
    (root || document).querySelectorAll('.bns-repeater').forEach(wireRepeater);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { init(); });
  } else {
    init();
  }
  window.BNSEditor = { init: init };
})();
