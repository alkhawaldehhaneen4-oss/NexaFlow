<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الوارد للدكتور</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <style>
    body { direction: rtl; text-align: right; }
    .notif{ display:flex; justify-content:center; margin: 10px 0 20px; }
    .pill{ display:inline-flex; align-items:center; gap:10px; padding: 10px 16px; border-radius: 999px; background: rgba(28,126,214,0.08); border: 1px solid rgba(28,126,214,0.25); font-weight: 700; font-size: 14px; }
    .dot{ width:10px; height:10px; border-radius:50%; background:#1c7ed6; }
    .empty{ text-align:center; padding: 40px 20px; opacity: .7; font-size: 15px; }
    .inbox{ display:grid; gap: 14px; margin-top: 10px; }
    .card{ border: 1px solid var(--border); border-radius: 16px; padding: 16px; background:#fff; display:flex; justify-content:space-between; gap: 14px; align-items:flex-start; }
    .left{ display:flex; gap: 12px; align-items:flex-start; }
    .icon{ width:44px; height:44px; border-radius: 14px; background: rgba(28,126,214,0.12); border: 1px solid rgba(28,126,214,0.2); display:flex; align-items:center; justify-content:center; font-weight:900; color:#1864ab; }
    .title{ margin:0; font-weight:900; font-size:16px; }
    .sub{ margin:6px 0 0; font-size:13px; opacity:.8; line-height:1.6; }
    .meta{ margin-top:6px; display:flex; gap:8px; flex-wrap:wrap; }
    .badge{ padding:4px 10px; border-radius:999px; font-size:12px; border:1px solid var(--border); background:#fff; }
    .badge.new{ background: rgba(255,165,0,0.15); border-color: rgba(255,165,0,0.35); font-weight:700; color:#8a4b00; }
    .badge.read{ background: rgba(0,0,0,0.05); border-color: rgba(0,0,0,0.15); font-weight:500; color:#333; }
    .badge.accepted{ background: rgba(0,128,0,0.15); border-color: rgba(0,128,0,0.3); font-weight:700; color:green; }
    .badge.rejected{ background: rgba(255,0,0,0.15); border-color: rgba(255,0,0,0.3); font-weight:700; color:red; }
    .actions{ display:flex; flex-direction:column; gap:8px; align-items:flex-end; }
    .actions .btn{ padding:6px 12px; font-size:13px; border:none; border-radius:8px; cursor:pointer; color:#fff; background:#1c7ed6; }
    .actions .btn.read{ background:#6c757d; }
    .actions .btn.accept{ background:green; }
    .actions .btn.reject{ background:red; }
    dialog{ width:min(900px,95%); border:none; border-radius:16px; padding:0; box-shadow:0 24px 70px rgba(15,23,42,0.18); }
    .modal-head{ padding:16px 18px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:#fff; }
    .modal-body{ padding:16px 18px; background:#fff; }
    .panel{ border:1px solid var(--border); border-radius:16px; padding:16px; }
    .grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:12px; }
    .xbtn{ background:transparent; border:none; font-size:18px; cursor:pointer; }
  </style>
</head>

<body>

<main class="page-wrapper container">

  <header style="text-align:center;">
    <p class="tag">Inbox</p>
    <h1>الطلبات الواردة للهيئة التدريسية</h1>
  </header>

  <div class="notif">
    <div class="pill">
      <span class="dot"></span>
      وصلك <span id="newCount">0</span> طلب جديد
    </div>
  </div>

  <section class="section-card">
    <h2 class="section-title">الطلبات الواردة</h2>

    <div id="inbox" class="inbox"></div>

    <div id="empty" class="empty">
      لا يوجد طلبات واردة حاليًا
    </div>
  </section>

</main>

<dialog id="modal">
  <div class="modal-head">
    <div>
      <strong id="mTitle">تفاصيل الطلب</strong>
      <div id="mMeta" style="opacity:.7;font-size:13px;"></div>
    </div>
    <button class="xbtn" onclick="modal.close()">✕</button>
  </div>

  <div class="modal-body">
    <div class="grid">
      <div class="panel">
        <strong>ملخص</strong>
        <pre id="mSummary"></pre>
      </div>
      <div class="panel">
        <strong>الحقول</strong>
        <pre id="mFields"></pre>
      </div>
    </div>
  </div>
</dialog>

<script>
  let submissions = @json($submissions);

  const inbox    = document.getElementById("inbox");
  const empty    = document.getElementById("empty");
  const newCount = document.getElementById("newCount");
  const modal    = document.getElementById("modal");

  function renderInbox(){
    inbox.innerHTML = "";
    empty.style.display = submissions.length === 0 ? "block" : "none";

    const newOnes = submissions.filter(s => s.isNew === true);
    newCount.textContent = newOnes.length;

    submissions.forEach(s => {
      const statusBadge = s.isNew ? 'new' : (s.status === 'مقبول' ? 'accepted' : (s.status === 'مرفوض' ? 'rejected' : 'read'));
      const statusText  = s.isNew ? 'وصل جديد' : (s.status || 'تم الاطلاع');

      const card = document.createElement("div");
      card.className = "card";

      card.innerHTML = `
        <div class="left">
          <div class="icon">📩</div>
          <div>
            <p class="title">${s.title}</p>
            <p class="sub">الطالب: <b>${s.student}</b> — النوع: ${s.type}</p>
            <div class="meta">
              <span class="badge ${statusBadge}">${statusText}</span>
              <span class="badge">${s.date}</span>
              <span class="badge">#${s.id}</span>
            </div>
          </div>
        </div>

        <div class="actions">
          <button class="btn" onclick="openDetails(${s.id})">عرض التفاصيل</button>
          <button class="btn read" onclick="markAsRead(${s.id})">تم الاطلاع</button>
          <button class="btn accept" onclick="markAsAccepted(${s.id})">قبول</button>
          <button class="btn reject" onclick="markAsRejected(${s.id})">رفض</button>
        </div>
      `;

      inbox.appendChild(card);
    });
  }

  function openDetails(id){
    const s = submissions.find(x => x.id === id);
    if(!s) return;

    document.getElementById("mTitle").textContent = s.title;
    document.getElementById("mMeta").textContent = `الطالب: ${s.student} — ${s.date}`;
    document.getElementById("mSummary").textContent = s.summary || "";
    document.getElementById("mFields").textContent =
      s.fields ? Object.entries(s.fields).map(([k,v]) => `${k}: ${v}`).join("\n") : "";

    modal.showModal();
  }

  function markAsRead(id){
    const s = submissions.find(x => x.id === id);
    if(!s) return;
    s.isNew = false;
    if(!s.status) s.status = 'تم الاطلاع';
    renderInbox();
  }

  function markAsAccepted(id){
    const s = submissions.find(x => x.id === id);
    if(!s) return;
    s.status = 'مقبول';
    s.isNew = false;
    renderInbox();
  }

  function markAsRejected(id){
    const s = submissions.find(x => x.id === id);
    if(!s) return;
    s.status = 'مرفوض';
    s.isNew = false;
    renderInbox();
  }

  renderInbox();
</script>

</body>
</html>
