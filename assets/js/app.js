
(function(){
  const slides=[...document.querySelectorAll(".slide")];
  if(!slides.length) return;
  let i=0;
  slides[0].classList.add("active");
  setInterval(()=>{
    slides[i].classList.remove("active");
    i=(i+1)%slides.length;
    slides[i].classList.add("active");
  },3500);
})();

function setSpeed(value){
  document.querySelectorAll(".speed").forEach(el=>{
    const input=el.querySelector("input");
    el.classList.toggle("active", input && input.value===value);
    if(input && input.value===value) input.checked=true;
  });
  localStorage.setItem("bashnet_speed", value);
}
function escapeHtml(s){ return String(s).replace(/[&<>"']/g, m=>({ "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;" }[m])); }
function toggleFaq(id){ const a=document.getElementById(id); if(!a) return; a.style.display = (a.style.display==="block") ? "none" : "block"; }
function filterSales(){
  const q=(document.getElementById("salesSearch")?.value||"").trim().toLowerCase();
  document.querySelectorAll("[data-sale-row]").forEach(row=>{
    const hay=(row.getAttribute("data-hay")||"").toLowerCase();
    row.style.display = hay.includes(q) ? "" : "none";
  });
}
document.addEventListener("DOMContentLoaded", ()=>{
  const savedSpeed=localStorage.getItem("bashnet_speed");
  if(savedSpeed) setSpeed(savedSpeed);
  renderLast3();
  const remember=document.getElementById("rememberCard");
  if(remember) remember.checked = localStorage.getItem("bashnet_remember")==="1";
  const cardInput=document.getElementById("cardNumber");
  if(cardInput && localStorage.getItem("bashnet_remember")==="1"){ cardInput.value = localStorage.getItem("bashnet_card") || ""; }
});
function onRememberToggle(){
  const remember=document.getElementById("rememberCard");
  const cardInput=document.getElementById("cardNumber");
  if(!remember || !cardInput) return;
  localStorage.setItem("bashnet_remember", remember.checked ? "1" : "0");
  if(!remember.checked) localStorage.removeItem("bashnet_card");
  else localStorage.setItem("bashnet_card", cardInput.value || "");
}
function onCardInput(){
  const remember=document.getElementById("rememberCard");
  const cardInput=document.getElementById("cardNumber");
  if(remember?.checked) localStorage.setItem("bashnet_card", cardInput.value || "");
}


function validateCard(input) {
  input.value = input.value.replace(/[^0-9]/g, '');
  if (input.value.length > 10) input.value = input.value.slice(0, 10);
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");
  const cardInput = document.getElementById("cardNumber");
  const remember = document.getElementById("rememberCard");

  if (!form) return;

  form.addEventListener("submit", (e) => {
    const card = (cardInput?.value || "").trim();
    const speed = document.querySelector('input[name="speed"]:checked')?.value || "";

    if (!/^\d{10}$/.test(card)) {
      e.preventDefault();
      alert("رقم الكرت لازم يكون 10 أرقام فقط");
      return;
    }

    if (remember?.checked) {
      localStorage.setItem("bashnet_remember", "1");
      localStorage.setItem("bashnet_card", card);
      localStorage.setItem("bashnet_speed", speed);
    } else {
      localStorage.setItem("bashnet_remember", "0");
      localStorage.removeItem("bashnet_card");
      localStorage.removeItem("bashnet_speed");
    }
});
});
