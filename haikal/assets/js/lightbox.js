(function(){
var lb=document.getElementById('lb'); if(!lb) return;
var items=[].slice.call(document.querySelectorAll('.gitem')),i=0,img=document.getElementById('lbimg'),cap=document.getElementById('lbcap');
function show(n){i=(n+items.length)%items.length;img.src=items[i].href;cap.textContent=items[i].dataset.cap||'';lb.hidden=false;}
items.forEach(function(a,n){a.addEventListener('click',function(e){e.preventDefault();show(n);});});
lb.querySelector('.x').onclick=function(){lb.hidden=true;};
lb.querySelector('.pv').onclick=function(){show(i-1);};
lb.querySelector('.nx').onclick=function(){show(i+1);};
document.addEventListener('keydown',function(e){if(lb.hidden)return;
 if(e.key==='ArrowLeft')show(i-1);if(e.key==='ArrowRight')show(i+1);if(e.key==='Escape')lb.hidden=true;});
var sx=0;lb.addEventListener('touchstart',function(e){sx=e.touches[0].clientX;});
lb.addEventListener('touchend',function(e){var d=e.changedTouches[0].clientX-sx;if(Math.abs(d)>50)show(d<0?i+1:i-1);});
})();
