import './bootstrap';

// dynamic background changer from data-bg attributes
document.addEventListener('DOMContentLoaded', function(){
  const bgEl = document.getElementById('dynamic-bg') || null;
  if(!bgEl) return;

  // auto-change background when topic cards hovered
  document.querySelectorAll('.topic-card').forEach(card=>{
    card.addEventListener('mouseenter', ()=>{
      const t = card.getAttribute('data-bg') || '';
      bgEl.className = 'dynamic-bg ' + t;
    });
    card.addEventListener('mouseleave', ()=>{
      bgEl.className = 'dynamic-bg';
    });
  });
});
