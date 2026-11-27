(function(){
  var imgs=[].slice.call(document.querySelectorAll('.galeri img'));
  var lb=document.getElementById('lightbox'),gbr=document.getElementById('lb-img'),info=document.getElementById('lb-info');
  var i=0;
  function tampil(n){i=(n+imgs.length)%imgs.length;gbr.src=imgs[i].src;info.textContent=(i+1)+' / '+imgs.length;}
  imgs.forEach(function(im,n){im.addEventListener('click',function(){tampil(n);lb.classList.add('buka');});});
  document.getElementById('lb-next').onclick=function(){tampil(i+1)};
  document.getElementById('lb-prev').onclick=function(){tampil(i-1)};
  document.getElementById('lb-tutup').onclick=function(){lb.classList.remove('buka')};
  lb.addEventListener('click',function(e){if(e.target===lb)lb.classList.remove('buka')});
  document.addEventListener('keydown',function(e){
    if(!lb.classList.contains('buka'))return;
    if(e.key==='ArrowRight')tampil(i+1);
    if(e.key==='ArrowLeft')tampil(i-1);
    if(e.key==='Escape')lb.classList.remove('buka');
  });
  var x0=null;
  lb.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});
  lb.addEventListener('touchend',function(e){
    if(x0===null)return;
    var dx=e.changedTouches[0].clientX-x0;
    if(Math.abs(dx)>50)tampil(dx<0?i+1:i-1);
    x0=null;
  });
})();
