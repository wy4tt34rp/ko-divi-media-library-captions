(function () {
  function ready(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn);
    } else {
      fn();
    }
  }

  function extractAttachmentId(img) {
    var cls = img && img.className ? String(img.className) : "";
    var match = cls.match(/\bwp-image-(\d+)\b/);
    return match ? match[1] : null;
  }

  ready(function () {
    var restBase = (window.KO_DMLC && window.KO_DMLC.restBase) ? window.KO_DMLC.restBase : null;
    if (!restBase) return;

    var modules = document.querySelectorAll(".et_pb_image");
    if (!modules || !modules.length) return;

    var cache = Object.create(null);

    function applyCaption(mod, captionText) {
      var captionEl = mod.querySelector(".et_pb_image_caption");

      // If no real Media Library caption, remove any existing Divi caption output
      if (!captionText) {
        if (captionEl) captionEl.remove();
        return;
      }

      // If caption exists, replace its text; otherwise create it.
      if (captionEl) {
        captionEl.textContent = captionText;
      } else {
        var caption = document.createElement("div");
        caption.className = "et_pb_image_caption";
        caption.textContent = captionText;
        mod.appendChild(caption);
      }
    }

    modules.forEach(function (mod) {
      var img = mod.querySelector("img");
      if (!img) return;

      var attachmentId = extractAttachmentId(img);
      if (!attachmentId) return;

      if (Object.prototype.hasOwnProperty.call(cache, attachmentId)) {
        applyCaption(mod, cache[attachmentId]);
        return;
      }

      fetch(restBase + attachmentId, { credentials: "same-origin" })
        .then(function (res) {
          if (!res.ok) throw new Error("Bad response");
          return res.json();
        })
        .then(function (data) {
          var captionText = (data && typeof data.caption === "string") ? data.caption.trim() : "";
          cache[attachmentId] = captionText; // cache even if empty
          applyCaption(mod, captionText);
        })
        .catch(function () {
          cache[attachmentId] = "";
          applyCaption(mod, "");
        });
    });
  });
})();