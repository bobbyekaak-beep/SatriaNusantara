const B=window.SN.gambar,A=window.SN.avatar;
const IMG={"av1":A+"avatar-1.png", "av2":A+"avatar-2.png", "av3":A+"avatar-3.png", "av4":A+"avatar-4.png", "av5":A+"avatar-5.png", "av6":A+"avatar-6.png", "av7":A+"avatar-7.png", "av8":A+"avatar-8.png", "p_caping_1":B+"p_caping_1.webp", "p_caping_2":B+"p_caping_2.webp", "p_caping_3":B+"p_caping_3.webp", "p_caping_batu":B+"p_caping_batu.webp", "p_kotang_1":B+"p_kotang_1.webp", "p_kotang_2":B+"p_kotang_2.webp", "p_kotang_3":B+"p_kotang_3.webp", "p_kotang_batu":B+"p_kotang_batu.webp", "p_tinju_1":B+"p_tinju_1.webp", "p_tinju_2":B+"p_tinju_2.webp", "p_tinju_3":B+"p_tinju_3.webp", "p_tinju_batu":B+"p_tinju_batu.webp", "p_terompah_1":B+"p_terompah_1.webp", "p_terompah_2":B+"p_terompah_2.webp", "p_terompah_3":B+"p_terompah_3.webp", "p_terompah_batu":B+"p_terompah_batu.webp", "p_terbang_1":B+"p_terbang_1.webp", "p_terbang_2":B+"p_terbang_2.webp", "p_terbang_3":B+"p_terbang_3.webp", "p_terbang_batu":B+"p_terbang_batu.webp", "t1":B+"t1.webp", "ch_0_2":B+"ch_0_2.webp", "mk_0_2":B+"mk_0_2.webp", "ch_0_3":B+"ch_0_3.webp", "mk_0_3":B+"mk_0_3.webp", "ch_1_2":B+"ch_1_2.webp", "mk_1_2":B+"mk_1_2.webp", "ch_1_3":B+"ch_1_3.webp", "mk_1_3":B+"mk_1_3.webp", "ch_2_2":B+"ch_2_2.webp", "mk_2_2":B+"mk_2_2.webp", "ch_2_3":B+"ch_2_3.webp", "mk_2_3":B+"mk_2_3.webp", "ch_3_2":B+"ch_3_2.webp", "mk_3_2":B+"mk_3_2.webp", "ch_3_3":B+"ch_3_3.webp", "mk_3_3":B+"mk_3_3.webp", "ch_4_2":B+"ch_4_2.webp", "mk_4_2":B+"mk_4_2.webp", "ch_4_3":B+"ch_4_3.webp", "mk_4_3":B+"mk_4_3.webp", "g33":B+"g33.webp", "g35":B+"g35.webp", "kn1":B+"kn1.webp", "kn2":B+"kn2.webp", "kn3":B+"kn3.webp", "rk1":B+"rk1.webp", "rk2":B+"rk2.webp", "rk3":B+"rk3.webp", "dp1":B+"dp1.webp", "dp2":B+"dp2.webp", "dp3":B+"dp3.webp", "g12":B+"g12.webp", "g13":B+"g13.webp", "g14":B+"g14.webp", "g22":B+"g22.webp", "g23":B+"g23.webp", "g24":B+"g24.webp", "g32":B+"g32.webp", "g34":B+"g34.webp", "c1diam":B+"c1diam.webp", "c1tusuk":B+"c1tusuk.webp", "c1lempar":B+"c1lempar.webp", "c1pental":B+"c1pental.webp", "c1terguling":B+"c1terguling.webp", "c1kabur":B+"c1kabur.webp", "c2diam":B+"c2diam.webp", "c2tusuk":B+"c2tusuk.webp", "c2lempar":B+"c2lempar.webp", "c2pental":B+"c2pental.webp", "c2kabur":B+"c2kabur.webp", "c3diam":B+"c3diam.webp", "c3tusuk":B+"c3tusuk.webp", "c3lempar":B+"c3lempar.webp", "c3pental":B+"c3pental.webp", "c3terguling":B+"c3terguling.webp", "c3kabur":B+"c3kabur.webp", "keris":B+"keris.webp", "latar1":B+"latar1.jpg", "latar2":B+"latar2.jpg", "latar3":B+"latar3.jpg", "p_terompah_rusak":B+"p_terompah_rusak.webp", "u_back":B+"u_back.webp", "u_seg_navy":B+"u_seg_navy.webp", "u_seg_gold":B+"u_seg_gold.webp", "u_seg_cream":B+"u_seg_cream.webp", "u_star_gold":B+"u_star_gold.webp", "u_star_silver":B+"u_star_silver.webp", "u_vol":B+"u_vol.webp", "u_pill_glow":B+"u_pill_glow.webp", "u_tray":B+"u_tray.webp", "u_bar_navy":B+"u_bar_navy.webp", "u_bar_gold":B+"u_bar_gold.webp", "u_slot":B+"u_slot.webp", "u_card":B+"u_card.webp", "u_pill":B+"u_pill.webp", "u_pill_cream":B+"u_pill_cream.webp", "u_frame":B+"u_frame.webp", "u_btn":B+"u_btn.webp", "u_parch":B+"u_parch.webp", "u_bg":B+"u_bg.png"},SZ={"c1diam": [512, 512], "c1diam_bb": [100, 35, 359, 484], "c1tusuk": [512, 512], "c1tusuk_bb": [16, 35, 461, 484], "c1lempar": [512, 512], "c1lempar_bb": [58, 35, 486, 484], "c1pental": [512, 512], "c1pental_bb": [43, 63, 458, 466], "c1terguling": [560, 512], "c1terguling_bb": [7, 5, 556, 471], "c1kabur": [512, 512], "c1kabur_bb": [14, 37, 389, 484], "c2diam": [512, 512], "c2diam_bb": [159, 29, 355, 494], "c2tusuk": [512, 512], "c2tusuk_bb": [16, 55, 497, 461], "c2lempar": [512, 512], "c2lempar_bb": [34, 33, 496, 464], "c2pental": [512, 512], "c2pental_bb": [15, 17, 493, 463], "c2kabur": [768, 512], "c2kabur_bb": [36, 22, 731, 478], "c3diam": [512, 512], "c3diam_bb": [11, 19, 512, 497], "c3tusuk": [512, 512], "c3tusuk_bb": [0, 102, 512, 480], "c3lempar": [512, 512], "c3lempar_bb": [7, 29, 512, 489], "c3pental": [512, 512], "c3pental_bb": [9, 35, 512, 502], "c3terguling": [512, 512], "c3terguling_bb": [6, 8, 506, 498], "c3kabur": [768, 512], "c3kabur_bb": [6, 102, 761, 484], "keris": [512, 95]};
const R=document.documentElement.style;
const $=s=>document.querySelector(s),h=(t,c,x)=>{const e=document.createElement(t);if(c)e.className=c;if(x!=null)e.innerHTML=x;return e};
const LULUS=10; // jumlah benar agar naik level (10 = semua benar)
const CAT=['Pakaian adat','Rumah adat','Tarian daerah','Alat musik','Kuliner nusantara'];
const CN=['Cakil Muda','Cakil Sakti','Cakil dan Pasukan'];
// [kategori, soal, [benar, pengecoh x3], penjelasan]. Semua soal: perlu diverifikasi ke sumber resmi sebelum dipakai anak.
const QL0=[[
[0,'*Baju bodo* adalah pakaian adat dari…',['Sulawesi Selatan','Sumatera Barat','Bali','Papua'],'Baju bodo dipakai perempuan Bugis dan Makassar di Sulawesi Selatan.'],
[0,'Kain *ulos* adalah tenunan khas suku…',['Batak','Dayak','Sasak','Asmat'],'Ulos ditenun suku Batak di Sumatera Utara dan dipakai dalam acara adat.'],
[1,'*Honai* adalah rumah adat dari…',['Papua','Aceh','Jawa Tengah','Kalimantan Barat'],'Honai berbentuk bulat beratap jerami dan hangat di pegunungan Papua.'],
[1,'*Rumah Gadang* beratap melengkung seperti tanduk kerbau. Rumah ini dari…',['Sumatera Barat','Bali','Maluku','Sulawesi Utara'],'Atap Rumah Gadang disebut bagonjong, ciri khas rumah adat Minangkabau.'],
[2,'Tari *Saman* berasal dari…',['Aceh','Bali','Maluku','Jawa Barat'],'Dimainkan sambil duduk berbaris dengan gerakan tangan yang kompak.'],
[2,'Tari *Kecak* dari *Bali* ditampilkan banyak penari yang menyerukan…',['“cak”','“hep”','“dum”','“tek”'],'Seruan “cak” yang bersahutan menjadi musik pengiring tari Kecak.'],
[3,'*Angklung* terbuat dari…',['Bambu','Besi','Kulit','Kaca'],'Angklung dari Jawa Barat dibunyikan dengan cara digoyangkan.'],
[3,'*Sasando* adalah alat musik petik dari…',['Nusa Tenggara Timur','Aceh','Jawa Tengah','Sulawesi Utara'],'Sasando dari Pulau Rote memakai penyangga daun lontar yang melengkung.'],
[4,'*Rendang* berasal dari daerah…',['Sumatera Barat','Bali','Papua','Kalimantan Timur'],'Rendang dimasak lama dengan santan dan rempah sehingga tahan lama.'],
[4,'*Papeda*, makanan khas Maluku dan Papua, dibuat dari…',['Sagu','Beras','Gandum','Jagung'],'Sagu diolah menjadi bubur kental yang lengket bernama papeda.']
],[
[0,'*Batik* dibuat dengan menggambar kain memakai cairan panas bernama…',['Malam (lilin cair)','Cat tembok','Arang','Getah karet'],'Batik khas Jawa digambar dengan malam, yaitu lilin cair yang panas.'],
[0,'*Tenun ikat* dibuat dengan mengikat … sebelum dicelup warna.',['Benang','Kain jadi','Kayu','Daun'],'Benang diikat lalu dicelup, sehingga warnanya membentuk corak, seperti tenun dari Nusa Tenggara Timur.'],
[1,'*Rumah Betang* adalah rumah panjang suku Dayak di…',['Kalimantan','Jawa Barat','Bali','Maluku'],'Rumah Betang dihuni banyak keluarga yang hidup rukun dalam satu rumah panjang.'],
[1,'*Tongkonan*, rumah adat suku Toraja, berasal dari…',['Sulawesi Selatan','Sumatera Utara','Papua','Bali'],'Atap Tongkonan melengkung dan menjulang, ciri khas rumah adat Toraja.'],
[2,'Tari *Lenso* dari Maluku dimainkan dengan membawa…',['Sapu tangan','Piring','Topeng','Kipas'],'“Lenso” berarti sapu tangan, yang dikibaskan mengikuti irama.'],
[2,'Tari *Piring* berasal dari…',['Sumatera Barat','Papua','Kalimantan','Nusa Tenggara'],'Penari bergerak lincah sambil membawa piring di telapak tangan.'],
[3,'*Gamelan* dari Jawa banyak terbuat dari logam, yaitu…',['Perunggu','Emas murni','Kaca','Plastik'],'Gamelan dimainkan bersama-sama, kebanyakan dengan cara dipukul.'],
[3,'*Sape’* adalah alat musik petik dari suku…',['Dayak','Batak','Sasak','Bugis'],'Sape’ dari Kalimantan memiliki dawai dan dimainkan dengan dipetik.'],
[4,'*Gudeg* khas Yogyakarta dimasak dari…',['Nangka muda','Pepaya muda','Pisang muda','Kelapa muda'],'Nangka muda dimasak lama dengan santan dan gula kelapa hingga manis.'],
[4,'*Pempek* khas Palembang dibuat dari daging…',['Ikan','Ayam','Sapi','Kambing'],'Pempek dari Sumatera Selatan dibuat dari ikan dan sagu, lalu dimakan dengan kuah cuko.']
],[
[0,'Mengapa kain *tenun* dan *batik tulis* sering berharga mahal?',['Dikerjakan tangan dan butuh waktu lama','Dibuat oleh mesin besar','Kainnya tidak bisa kusut','Hanya punya satu warna'],'Menenun dan membatik dengan tangan perlu ketelatenan, jadi satu kain bisa dikerjakan berhari-hari.'],
[0,'Mengapa *pakaian adat* tiap daerah berbeda-beda?',['Budaya, iklim, dan bahan alamnya berbeda','Hanya ada satu pabrik kain','Semua daerah dilarang meniru','Kain hanya dijual di satu pulau'],'Budaya, cuaca, dan bahan alam yang berbeda membuat corak pakaian tiap daerah unik.'],
[1,'Mengapa banyak *rumah adat* dibangun berbentuk *panggung*?',['Agar terhindar dari banjir, lembap, dan hewan liar','Agar rumah terlihat lebih pendek','Agar tidak perlu atap','Agar mudah dipindah memakai roda'],'Kolong rumah membuat lantai kering, sejuk, dan lebih aman.'],
[1,'Mengapa *atap* rumah adat di daerah hujan deras dibuat *miring*?',['Agar air hujan cepat mengalir turun','Agar rumah mudah dicat','Agar burung tidak hinggap','Agar rumah terlihat lebih tinggi'],'Atap miring menjaga rumah tetap kering karena air tidak menggenang.'],
[2,'Mengapa Tari *Saman* butuh gerakan yang sangat *kompak*?',['Penari harus saling menyesuaikan irama dan gerak','Agar penarinya cepat lelah','Karena tidak ada musik','Karena penari menari sendiri-sendiri'],'Gerakan serempak membuat Saman indah dan menunjukkan kerja sama.'],
[2,'Apa manfaat belajar *tari daerah* bagi kita?',['Ikut menjaga budaya agar tidak punah','Agar tari itu bisa dijual mahal','Agar hanya orang tertentu yang bisa menari','Agar tidak perlu belajar pelajaran lain'],'Dengan belajar dan menarikannya, budaya tetap hidup untuk generasi berikutnya.'],
[3,'Mengapa *angklung* dimainkan banyak orang sekaligus?',['Satu angklung hanya bernada satu, jadi lagu butuh banyak pemain','Karena angklung sangat berat','Karena angklung hanya bunyi saat hujan','Karena satu orang dilarang memainkannya'],'Tiap angklung menghasilkan satu nada, jadi pemain bergiliran membunyikannya.'],
[3,'Mengapa alat musik *bambu* mudah ditemukan di Indonesia?',['Bambu tumbuh subur di banyak daerah','Bambu hanya tumbuh di Bali','Bambu dibuat di pabrik','Bambu diimpor dari luar negeri'],'Bambu murah, ringan, dan tumbuh di banyak daerah, jadi cocok dibuat alat musik.'],
[4,'Mengapa *rendang* tahan disimpan lama dan cocok dibawa merantau?',['Dimasak lama sampai kuahnya mengering','Dimasak sebentar saja','Direndam air es','Dibekukan berbulan-bulan'],'Memasak lama dengan rempah mengeringkan kuah, sehingga rendang lebih awet.'],
[4,'Mengapa banyak masakan nusantara memakai *rempah*?',['Rempah tumbuh di negeri kita dan memberi rasa khas','Rempah dilarang dimakan','Rempah tidak punya rasa','Rempah hanya untuk hiasan'],'Rempah seperti kunyit, jahe, dan kencur membuat masakan nusantara kaya rasa.']
]];
// Soal dari database (bila lengkap) menggantikan soal bawaan QL0
const QL=(window.SN.soal&&window.SN.soal.length===3)?window.SN.soal:QL0;
// Urutan serangan dan selingan (Cakil menusuk, Gatotkaca menghindar) berbeda tiap level
// kategori soal = perlengkapan = gerakan duel. Indeks kategori: 0 caping, 1 kotang, 2 tinju, 3 terompah, 4 kesaktian
const EQ=['Caping Basunanda','Kotang Antakusuma','Tinju','Terompah Padakacarma','Kesaktian terbang'],SH=['Caping','Kotang','Tinju','Terompah','Kesaktian'],SLOT=['caping','kotang','tinju','terompah','terbang'];
const ORD=[0,1,4,3,2],CEN=[[224,70],[240,190],[165,325],[240,520],[240,385]];
// wilayah tiap bagian tubuh pada pose berdiri (kanvas 448x600), diukur dari kisi koordinat
const REG=[[[0,0,448,148]],[[130,140,350,232],[185,232,300,292]],[[118,232,205,360],[280,232,352,360]],[[40,440,448,600]],[[185,285,310,360],[40,360,448,448]]];
const DESC=['Serangan Gatotkaca makin tepat sasaran.','Perisai dada menahan tusukan Cakil.','Pukulan makin bertenaga.','Gatotkaca makin lincah menghindar.','Kesaktian terbang makin hebat.'];
let S=null,L=1,mode='',busy=false,skip=false,bt=0,RM=matchMedia('(prefers-reduced-motion:reduce)').matches,snd=true,AC=null,av=1;
try{S=JSON.parse(localStorage.getItem('sn3')||'null')}catch(e){}
const save=()=>{try{localStorage.setItem('sn3',JSON.stringify(S))}catch(e){}};
const shuf=a=>{a=a.slice();for(let i=a.length;i>1;){const j=Math.random()*i--|0;[a[i],a[j]]=[a[j],a[i]]}return a};
function tone(f,d,t='sine',v=.12,dl=0){if(!snd||!AC)return;const o=AC.createOscillator(),g=AC.createGain();o.type=t;o.frequency.value=f;g.gain.setValueAtTime(v,AC.currentTime+dl);g.gain.exponentialRampToValueAtTime(.001,AC.currentTime+dl+d);o.connect(g);g.connect(AC.destination);o.start(AC.currentTime+dl);o.stop(AC.currentTime+dl+d)}
const sfx={ok:()=>{tone(523,.15,'triangle');tone(784,.25,'triangle',.12,.12)},no:()=>tone(294,.35),hit:()=>{tone(110,.2,'square',.15);tone(70,.25,'sawtooth',.1)},dive:()=>{for(let i=0;i<6;i++)tone(900-i*120,.1,'sawtooth',.05,i*.06)},win:()=>[523,659,784,1047].forEach((f,i)=>tone(f,.3,'triangle',.12,i*.14)),clk:()=>tone(440,.05,'square',.05),thr:()=>{for(let i=0;i<4;i++)tone(700+i*90,.08,'triangle',.06,i*.07)}};
const dlg=x=>{$('#dl').innerHTML=x;$('#ov').classList.add('on')},close=()=>$('#ov').classList.remove('on');
const G=$('#G'),C=$('#C'),GW=$('#GW'),CW=$('#CW'),SG=$('#sg'),cap=$('#cap');
let KG=1,KC=1;
function layout(){const H=SG.clientHeight,b=SZ['c'+L+'diam_bb'];KG=H*.84/600;KC=H*.62/(b[3]-b[1]);G.style.width=448*KG+'px';pc(C.dataset.k||'diam')}
const upn=()=>S.up.reduce((a,b)=>a+b,0),CC={},IM={};
const ldi=k=>IM[k]||(IM[k]=new Promise(r=>{const i=new Image();i.onload=()=>r(i);i.src=IMG[k]}));
const cvs=()=>{const c=document.createElement('canvas');c.width=448;c.height=600;return c};
const TIER=()=>[0,1,2,3,4].map(c=>Math.min(3,L+(S.up[c]?1:0)));
// gambar berdiri = dasar level 1 + lapisan tiap bagian (gambar rantai dibatasi masker perubahan). Level 3: bagian yang menguat diberi kilau
async function comp(){const T=TIER(),key=L+T.join('')+(L===3?S.up.join(''):'');if(CC[key])return CC[key];
 const cv=cvs(),x=cv.getContext('2d');x.drawImage(await ldi('t1'),0,0);
 for(let c=0;c<5;c++)for(let t=2;t<=3;t++){if(T[c]<t)continue;const im=await ldi(`ch_${c}_${t}`),mk=await ldi(`mk_${c}_${t}`),o=cvs(),ox=o.getContext('2d');
  ox.drawImage(im,0,0);ox.globalCompositeOperation='destination-in';ox.drawImage(mk,0,0);
  x.globalCompositeOperation='destination-out';x.drawImage(mk,0,0);x.globalCompositeOperation='source-over';x.drawImage(o,0,0)}
 if(L===3)for(let c=0;c<5;c++){if(!S.up[c])continue;const im=await ldi(`ch_${c}_3`),mk=await ldi(`mk_${c}_3`),o=cvs(),ox=o.getContext('2d');ox.filter='brightness(1.35) saturate(1.2)';ox.drawImage(im,0,0);ox.filter='none';ox.globalCompositeOperation='destination-in';ox.drawImage(mk,0,0);x.drawImage(o,0,0)}
 return CC[key]=cv.toDataURL('image/webp',.88)}
// pose berdiri memakai gambar gabungan. Pose aksi memakai gambar utuh: tingkat berikutnya setelah 3 bagian menguat. 5 menukik, 6 kena serang, 7 retak
function pg(k){const tr=Math.min(3,L+(upn()>=3?1:0));
 if(k===1){const key=L+TIER().join('')+(L===3?S.up.join(''):'');G.dataset.i=1;if(CC[key]){G.src=CC[key];G.style.visibility=''}else{G.style.visibility='hidden';comp().then(u=>{if(G.dataset.i==='1'){G.src=u;G.style.visibility=''}})}}
 else{G.dataset.i=0;G.style.visibility='';G.src=IMG[k===5?(L===3?'g35':'g'+tr+'3'):k===6?'kn'+tr:k===7?'rk'+tr:'g'+tr+k]}}
let curC=-1;
async function upgrade(c){
 const bf=await comp();S.up[c]=1;save();const af=await comp();sfx.win();if(G.dataset.i==='1')G.src=af;tray();$('#eq'+c).classList.add('up');
 if(skip)return;
 dlg(`<h2>${EQ[c]} menguat!</h2><div class="tf"><img src="${bf}" alt=""><img class="ta" src="${af}" alt="Gatotkaca setelah ${EQ[c]} menguat"></div><p style="margin:6px 0 10px"><img class="ic2" src="${IMG['p_'+SLOT[c]+'_'+L]}" alt="">${DESC[c]}</p><button class="btn" id="tfx">Lanjut</button>`);
 await new Promise(r=>{const t=setTimeout(r,RM?1500:3600);$('#tfx').onclick=()=>{clearTimeout(t);r()};$('#tfx').focus()});close();cap.textContent='';
}
function pc(k){if(!IMG['c'+L+k])k='pental';C.dataset.k=k;C.src=IMG['c'+L+k];C.style.width=SZ['c'+L+k][0]*KC+'px';C.style.transform='translateX(-50%)'}
const run=(el,kf,ms,e='ease-out')=>skip?0:el.animate(RM?[{opacity:.6},{opacity:1}]:kf,{duration:RM?250:ms,easing:e}).finished.catch(()=>0);
const wait=ms=>new Promise(r=>setTimeout(r,skip?0:RM?Math.min(ms,250):ms));
function fx(x,y,css,ms=700){if(skip||RM)return;const d=h('div','fx');d.style.cssText=`left:${x}%;top:${y}%;${css}`;SG.append(d);d.animate([{transform:'translate(-50%,-50%) scale(.3)',opacity:1},{transform:'translate(-50%,-50%) scale(1.6)',opacity:0}],{duration:ms,easing:'ease-out'}).onfinish=()=>d.remove()}
function say(t,x,y){if(skip)return;const d=h('div','dmg',t);d.style.left=x+'%';d.style.top=y+'%';SG.append(d);setTimeout(()=>d.remove(),1000)}
function pilihSoal(l){const d=[];for(let c=0;c<5;c++){const ids=[];QL[l-1].forEach((q,i)=>{if(q[0]===c)ids.push(i)});d.push(...shuf(ids).slice(0,2))}return shuf(d)}
function newLevel(l){S.lvl=l;S.qs=pilihSoal(l).map(i=>({i,p:shuf([0,1,2,3]),r:null}));S.pos=0;S.sem=100;S.up=[0,0,0,0,0];S.fase='duel';save()}
const SV={ok:c=>`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg>`,no:c=>`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="3" stroke-linecap="round"><path d="M12 4.5v10M12 19.5v.5"/></svg>`};
async function good(k){
 const c=QL[L-1][S.qs[k].i][0];let st=0;for(let j=k;j>=0&&S.qs[j].r===1;j--)st++;
 const pam=L>1&&st>=3&&st%3===0;
 if(c===1){cap.textContent='Cakil menusuk! Kotang menahannya!';await stab('block')}
 else if(c===3){cap.textContent='Cakil menusuk! Terompah membuat Gatotkaca menghindar!';await stab(false)}
 else if(L>1&&k%3===2){cap.textContent='Cakil menusuk! Gatotkaca menghindar!';await stab(false)}
 const t=pam?'menukik':['bidik','pukul','pukul','lompat','menukik'][c];
 cap.textContent=pam?'Pamungkas! Tiga jawaban benar berturut-turut!':['Caping membidik tepat sasaran!','Gatotkaca memukul Cakil!','Tinju menghantam Cakil!','Gatotkaca melompat menyerang!','Kesaktian terbang! Gatotkaca menukik!'][c];
 await attack(t,pam||c===2);cap.textContent='';
 if(!S.up[c])await upgrade(c);else{say('Menguat!',22,38);fx(24,55,'width:120px;height:120px;border:5px solid #FFE08A');await wait(500)}
}
const bad=async()=>{cap.textContent='Cakil menusuk dan mengenai Gatotkaca. Tamengnya retak!';await stab(true);cap.textContent=''};
async function dodge(){const W=SG.clientWidth;pg(4);if(!skip&&!RM){const gh=G.cloneNode();gh.className='gh';gh.style.width=G.style.width;GW.prepend(gh);gh.animate([{transform:'none',opacity:.6},{transform:`translateX(${-.12*W}px)`,opacity:0}],{duration:700,easing:'ease-out'}).onfinish=()=>gh.remove()}say('Menghindar!',20,40);await run(GW,[{transform:'none'},{transform:`translateX(${-.07*W}px)`,offset:.4},{transform:'none'}],700);pg(1)}
async function block(){const W=SG.clientWidth;fx(30,55,'width:150px;height:150px;border:7px solid #FFE08A;background:#FFE08A33',700);say('Tertahan!',20,40);sfx.hit();await run(GW,[{transform:'none'},{transform:`translateX(${-.02*W}px)`},{transform:'none'}],500);await wait(300)}
async function stab(hit){
 const W=SG.clientWidth;pc('tusuk');const p=run(CW,[{transform:'none'},{transform:`translateX(${.06*W}px)`,offset:.25},{transform:`translateX(${-.3*W}px)`,offset:.55},{transform:`translateX(${-.3*W}px)`,offset:.7},{transform:'none'}],1000,'ease-in-out');
 await wait(430);
 if(hit===true){sfx.hit();pg(6);fx(30,56,'width:90px;height:90px;border:5px solid #fff');say('Aduh!',20,40);run(GW,[{transform:'none'},{transform:`translateX(${-.03*W}px) rotate(-4deg)`},{transform:'none'}],450);await wait(600);pg(7);cap.textContent='Tamengnya retak!';await wait(900);pg(1)}
 else if(hit==='block')await block();else await dodge();
 await p;pc('diam')
}
async function attack(t,big){
 const W=SG.clientWidth,H=SG.clientHeight;let ms,kf,im;
 if(t==='bidik'){fx(72,56,'width:150px;height:150px;border:4px solid #FFE08A',600);await wait(550);t='pukul'}
 if(t==='pukul'){pg(2);ms=1000;im=430;kf=[{transform:'none'},{transform:`translateX(${-.03*W}px) scale(.96,1.03)`,offset:.2},{transform:`translateX(${.27*W}px) scale(1.06,.96)`,offset:.42},{transform:`translateX(${.25*W}px)`,offset:.65},{transform:'none'}]}
 else{pg(t==='menukik'?5:3);ms=1300;im=800;const ax=t==='menukik'?.02:.12,ay=t==='menukik'?-.75:-.5;if(t==='menukik')sfx.dive();kf=[{transform:'none'},{transform:`translate(${ax*W}px,${ay*H}px)`,offset:.38},{transform:`translate(${.27*W}px,${-.02*H}px)`,offset:.62},{transform:`translate(${.25*W}px,0)`,offset:.78},{transform:'none'}]}
 const p=run(GW,kf,ms,t==='pukul'?'cubic-bezier(.3,1.3,.5,1)':'ease-in-out');await wait(im);
 sfx.hit();fx(72,56,big?'width:240px;height:240px;border:8px solid #fff':'width:150px;height:150px;border:6px solid #FFE08A');pc('pental');bars();run(CW,[{transform:'none'},{transform:`translateX(${.05*W}px) rotate(8deg)`},{transform:'none'}],500);
 await p;await wait(250);pg(1);pc('diam')
}
// penutup duel: Cakil melempar keris, dihindari, keris kembali, Cakil kabur
async function finale(){
 const my=bt,W=SG.clientWidth,H=SG.clientHeight,n=L,ks=[];skip=false;
 cap.textContent='Cakil melempar keris!';pc('lempar');await wait(700);sfx.thr();pc('diam');
 const kw=.24*W,kh=kw*SZ.keris[1]/SZ.keris[0];
 for(let i=0;i<n;i++){const k=h('img','kr');k.src=IMG.keris;k.style.width=kw+'px';k.style.display='block';SG.append(k);ks.push(k)}
 const P=(x,y,r)=>({transform:`translate(${x*W-kw/2}px,${y*H-kh/2}px) rotate(${r}deg)`});
 const flights=ks.map((k,i)=>{const dy=(i-(n-1)/2)*.12;return skip?0:k.animate(RM?[{opacity:.5},{opacity:1}]:[P(.7,.5+dy,180),P(.3,.52+dy,-100),P(.05,.4+dy,-300),P(.14,.2+dy,-420),P(.3,.3+dy,-520),P(.28,.45,-540),P(.72,.55+dy,-540)],{duration:RM?250:3600,delay:i*180,easing:'ease-in-out',fill:'forwards'}).finished.catch(()=>0)});
 await wait(900);cap.textContent='Gatotkaca menghindar!';await dodge();
 cap.textContent='Kerisnya berbalik mengejar!';await wait(1100);
 cap.textContent='Gatotkaca melompat!';pg(3);run(GW,[{transform:'none'},{transform:`translate(${.04*W}px,${-.4*H}px)`,offset:.5},{transform:'none'}],900);await wait(900);pg(1);
 await Promise.all(flights);ks.forEach(k=>k.remove());
 cap.textContent='Keris Balik! Cakil terkena kerisnya sendiri.';sfx.hit();fx(72,56,'width:170px;height:170px;border:6px solid #FFE08A');pc('terguling');run(CW,[{transform:'none'},{transform:`translateX(${.06*W}px) rotate(14deg)`},{transform:'none'}],700);await wait(1100);
 pc('kabur');cap.textContent='Cakil kabur!';await run(CW,[{transform:'none'},{transform:`translateX(${.6*W}px)`}],1100,'ease-in');CW.style.opacity=0;await wait(300);
 CW.style.opacity=1;return my===bt;
}
function unlock(){if(!AC)try{AC=new(window.AudioContext||window.webkitAudioContext)()}catch(e){}if(AC&&AC.state==='suspended')AC.resume()}
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
function toast(t){const e=$('#toast');e.textContent=t;e.classList.add('on');clearTimeout(toast.t);toast.t=setTimeout(()=>e.classList.remove('on'),2800)}
function show(id){$('#toast').classList.remove('on');document.querySelectorAll('.s').forEach(s=>s.classList.toggle('on',s.id===id));$('#bk').hidden=id==='home';$('#seg').hidden=id!=='duel';$('#chip').hidden=id!=='lvl'}
const stars=(n,w=30)=>[1,2,3].map(i=>`<img src="${IMG[i<=n?'u_star_gold':'u_star_silver']}" width="${w}" height="${w}" alt="">`).join('');
function tray(){const t=$('#eqt');t.innerHTML='';SLOT.forEach((s,c)=>{const f=h('figure',c===curC?'cur':''),on=S.up[c];f.id='eq'+c;f.innerHTML=`<div class="sf"><img src="${IMG['p_'+s+'_'+(on?L:'batu')]}" alt="${EQ[c]}${on?', bintang '+L:', belum didapat'}"></div><span class="lbl">${SH[c]}</span>`;t.append(f)})}
function bars(){const e=Math.max(0,100-S.qs.filter(q=>q.r===1).length*10);$('#hg').style.clipPath=`inset(0 ${100-S.sem}% 0 0)`;$('#hc').style.clipPath=`inset(0 0 0 ${100-e}%)`}
function setup(){L=S.lvl;S.up=S.up||[0,0,0,0,0];SG.style.setProperty('--sb',`url(${IMG['latar'+L]})`);$('#cn').textContent=CN[L-1];$('#lvb').innerHTML=`<span class="lbl">Level ${L}</span><div>${stars(L,30)}</div>`;layout();pg(1);pc('diam');cap.textContent='';bars();tray();GW.style.opacity=1}
function seg(){const s=$('#seg');s.innerHTML='';for(let k=0;k<10;k++){const q=S.qs[k]||{};s.append(h('i',q.r===1?'on':q.r===0?'x':(k===S.pos&&S.fase==='duel'?'cur':'')))}}
function fitText(){
 const q=$('#qt');
 if(q.offsetParent&&q.dataset.b){let s=+q.dataset.b;q.style.fontSize=s+'px';while(q.offsetHeight>118&&s>16)q.style.fontSize=(--s)+'px'}
 document.querySelectorAll('#op .o span').forEach(e=>{let s=27;e.style.whiteSpace='nowrap';e.style.fontSize=s+'px';while(e.scrollWidth>e.clientWidth&&s>20)e.style.fontSize=(--s)+'px';
  if(e.scrollWidth>e.clientWidth){e.style.whiteSpace='normal';s=22;e.style.fontSize=s+'px';while(e.scrollHeight>e.clientHeight+1&&s>14)e.style.fontSize=(--s)+'px'}});
 const p=$('#fp');if(p.offsetParent){let s=p.parentNode.classList.contains('hint')?21:21;p.style.fontSize=s+'px';while(p.scrollHeight>p.clientHeight+1&&s>14)p.style.fontSize=(--s)+'px'}
}
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(()=>{try{fitText()}catch(e){}});
function hint(){const f=$('#fb');f.className='fb hint';$('#fh').innerHTML='';$('#fp').textContent='Pilih jawaban yang menurutmu paling tepat.';$('#nx').hidden=true}
function ask(){
 if(S.pos>=10)return fin();
 mode='duel';show('duel');setup();seg();busy=false;
 const cur=S.qs[S.pos],q=QL[L-1][cur.i],txt=q[1].replace(/\*/g,'');
 $('#tg').textContent=`${CAT[q[0]]} · soal ${S.pos+1} dari 10`;
 const qt=$('#qt');qt.innerHTML=q[1].replace(/\*(.+?)\*/g,'<b class="hl">$1</b>');qt.dataset.b=txt.length>90?25:txt.length>62?28:32;
 curC=q[0];tray();hint();
 const op=$('#op');op.innerHTML='';cur.p.forEach(pi=>{const b=h('button','o f',`<span>${q[2][pi]}</span>`);b.dataset.ok=pi===0?1:0;b.onclick=()=>pick(b,cur);op.append(b)});
 $('#rd').hidden=!('speechSynthesis' in window);fitText();
 $('#rd').onclick=()=>{speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(txt+' '+cur.p.map(p=>q[2][p]).join(', '));u.lang='id-ID';speechSynthesis.speak(u)};
}
async function pick(b,cur){
 if(busy)return;busy=true;const ok=b.dataset.ok==='1',k=S.pos,q=QL[L-1][cur.i];
 document.querySelectorAll('.o').forEach(o=>{o.disabled=true;if(o.dataset.ok==='1'){o.classList.add('ok');o.insertAdjacentHTML('afterbegin',SV.ok('#3a2300'))}});
 if(!ok){b.classList.add('no');b.insertAdjacentHTML('afterbegin',SV.no('#E4572E'))}
 cur.r=ok?1:0;if(!ok)S.sem=Math.max(10,S.sem-10);save();seg();ok?sfx.ok():sfx.no();
 const f=$('#fb');f.className='fb on'+(ok?'':' no');
 $('#fh').innerHTML=ok?SV.ok('#14204F')+'Hebat! Gatotkaca menyerang.':SV.no('#E4572E')+'Hampir! Yuk lihat penjelasannya.';$('#fp').textContent=q[3];fitText();
 const n=$('#nx');n.hidden=false;n.disabled=true;
 const my=bt;skip=false;
 await (ok?good(k):bad());bars();if(my!==bt)return;
 skip=false;n.disabled=false;n.onclick=()=>{S.pos++;save();ask()};n.focus();
}
async function fin(){show('duel');setup();seg();hint();$('#op').innerHTML='';$('#qt').textContent='Duel hampir selesai…';$('#qt').dataset.b=32;$('#qt').style.fontSize='32px';$('#tg').textContent='';$('#rd').hidden=true;$('#fp').textContent='Bersiaplah! Cakil akan melempar kerisnya…';const my=bt;if(!(await finale())||my!==bt)return;result()}
function chain(x1,y1,x2,y2){const n=Math.round(Math.hypot(x2-x1,y2-y1)/36),a=Math.atan2(y2-y1,x2-x1)*180/Math.PI;let s='';for(let i=0;i<=n;i++){const x=x1+(x2-x1)*i/n,y=y1+(y2-y1)*i/n,e=i%2,rx=e?12:23,ry=e?7:13;s+=`<g transform="rotate(${a} ${x} ${y})"><ellipse cx="${x}" cy="${y}" rx="${rx}" ry="${ry}" fill="none" stroke="#1d212b" stroke-width="13"/><ellipse cx="${x}" cy="${y}" rx="${rx}" ry="${ry}" fill="none" stroke="#9ba4b4" stroke-width="8"/><ellipse cx="${x-1}" cy="${y-2}" rx="${rx}" ry="${ry}" fill="none" stroke="#dfe5ef" stroke-width="2.5" opacity=".8"/></g>`}return s}
const SEAL=`<svg class="seal" viewBox="0 0 440 660" aria-hidden="true">${chain(-10,120,450,440)}${chain(450,120,-10,440)}<path d="M178 296v-46a42 42 0 0 1 84 0v46" fill="none" stroke="#1d212b" stroke-width="26"/><path d="M178 296v-46a42 42 0 0 1 84 0v46" fill="none" stroke="#aab3c2" stroke-width="15"/><rect x="144" y="288" width="152" height="120" rx="20" fill="#1d212b"/><rect x="150" y="294" width="140" height="108" rx="15" fill="url(#lk)"/><circle cx="220" cy="338" r="15" fill="#1d212b"/><rect x="214" y="342" width="12" height="40" rx="5" fill="#1d212b"/><defs><linearGradient id="lk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c8cfda"/><stop offset="1" stop-color="#6b7384"/></linearGradient></defs></svg>`;
function levels(){
 show('lvl');S.maxL=S.maxL||1;save();
 $('#chip').innerHTML=`<img src="${IMG['av'+S.av]}" alt=""><b>${esc(S.n)}</b>`;
 $('#lh').textContent=S.maxL<2?'Selesaikan level 1 untuk membuka level berikutnya.':S.maxL<3?'Selesaikan level 2 untuk membuka level 3.':S.fin3?'Semua level selesai. Hebat sekali!':'Semua level terbuka. Selamat bermain!';
 const box=$('#lcards');box.innerHTML='';
 for(let l=1;l<=3;l++){
  const open=l<=S.maxL,done=l<S.maxL||(l===3&&!!S.fin3),bb=SZ['c'+l+'diam_bb'],k=200/(bb[3]-bb[1]),w=SZ['c'+l+'diam'];
  const c=h('div','nine lc'+(open?'':' sealed'));c.style.left=(100+(l-1)*480)+'px';
  c.innerHTML=`<h2>Level ${l}</h2><div class="st">${stars(l,34)}</div><div class="scn" style="background-image:url(${IMG['latar'+l]})"><img class="g" src="${IMG['dp'+l]}" alt=""><img src="${IMG['c'+l+'diam']}" alt="" style="width:${w[0]*k}px;right:${l===3?-30:6}px;bottom:${-(w[1]-bb[3])*k-2}px"></div><div class="cn">${CN[l-1]}</div><div class="tag${done?' ok':''}">${done?'Selesai ✓':open?'Ayo mulai!':''}</div>${open?`<button class="btn">${done?'Main lagi':'Main'}</button>`:`<div class="why">Disegel<br><span style="font-size:21px">Selesaikan level ${l-1} dulu</span></div>${SEAL}`}`;
  if(open)c.querySelector('.btn').onclick=()=>{unlock();sfx.clk();newLevel(l);ask()};
  else{c.tabIndex=0;c.setAttribute('role','button');c.setAttribute('aria-disabled','true');c.setAttribute('aria-label',`Level ${l} disegel. Selesaikan level ${l-1} dulu.`);
   const t=()=>{unlock();sfx.no();c.classList.remove('sh');void c.offsetWidth;c.classList.add('sh');toast(`Level ${l} masih disegel. Selesaikan level ${l-1} dulu.`)};c.onclick=t;c.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();t()}}}
  box.append(c)}
}
function result(){
 const bn=S.qs.filter(q=>q.r===1).length,naik=bn>=LULUS,sm=S.sem,sk=100*bn+2*sm+(naik?300:0);
 if(S.fase!=='hasil'){S.fase='hasil';S.last={bn,naik,sm,sk,l:L};if(naik){S.tot=(S.tot||0)+sk;S.maxL=Math.max(S.maxL||1,Math.min(3,L+1));if(L===3)S.fin3=1}save();if(window.SN.simpan)window.SN.simpan({level:L,benar:bn,skor:sk,naik:naik})}
 const x=S.last,l=x.l,all=x.naik&&l===3;show('res');sfx.win();
 const nl=x.naik?Math.min(3,l+1):l;
 $('#ri').src=IMG['dp'+(all?3:nl)];$('#ri').alt='Gatotkaca level '+nl;$('#ri').className=x.naik?'pu':'';
 $('#rs2').innerHTML=stars(all?3:x.naik?nl:l,42);
 $('#rt').textContent=all?'Gatotkaca Pahlawan Nusantara!':x.naik?`Naik ke level ${nl}!`:'Cakil kabur untuk sementara!';
 $('#rk').textContent=all?'Kamu menaklukkan ketiga Cakil. Hebat sekali!':x.naik?'Semua jawabanmu benar, jadi Gatotkaca makin kuat.':'Perkuat Gatotkaca dengan menjawab semua soal benar, lalu coba lagi.';
 const rows=[[`Jawaban benar (${x.bn} × 100)`,100*x.bn],[`Sisa semangat (${x.sm} × 2)`,2*x.sm],['Bonus semua benar',x.naik?300:0],['Total skor level',x.sk]];
 $('#rw').innerHTML='<h3 class="hh">Skor level ini</h3>'+rows.map((r,i)=>`<div class="row${i==3?' tot':''}"><span>${r[0]}</span><b>${r[1]}</b></div>`).join('');
 const by=[0,0,0,0,0];S.qs.forEach(q=>{if(q.r===1)by[QL[l-1][q.i][0]]++});
 $('#sm').innerHTML=CAT.map((c,i)=>`<div class="sum"><span>${c}</span><div>${[0,1].map(j=>`<i class="${j<by[i]?'on':''}"></i>`).join('')}</div><b>${by[i]}/2</b></div>`).join('');
 const mx=Math.max(...by),mn=Math.min(...by);
 $('#sy').textContent=mn===2?'Hebat! Kamu kuat di semua bidang.':`Kamu kuat di ${CAT[by.indexOf(mx)].toLowerCase()}. Ayo pelajari ${CAT[by.indexOf(mn)].toLowerCase()} lagi!`;
 const T=(S.tot||0)+(x.naik?0:x.sk),Ls=(window.SN.peringkat||[['Bima Pratama',2150,3],['Dinda Lestari',1820,2],['Sekar Ayu',1500,4],['Putu Wijaya',1210,6],['Ayu Ningsih',980,5],['Joko Santoso',700,7]]).concat([[S.n,T,S.av,1]]).sort((a,b)=>b[1]-a[1]);
 const me=Ls.findIndex(r=>r[3]);const v=Ls.slice(0,5);if(me>=5)v.push(Ls[me]);
 $('#lb').innerHTML=v.map(r=>`<div class="row${r[3]?' me':''}"><span><b>${Ls.indexOf(r)+1}.</b> <img src="${IMG['av'+r[2]]}" alt=""><span class="nm">${esc(r[0])}${r[3]?' (kamu)':''}</span></span><b>${r[1]}</b></div>`).join('')+`<div class="tt">Skor totalmu<b>${T}</b></div>`;
 const back=()=>{S.fase='menu';save();levels()},n2=$('#nx2'),ag=$('#ag');
 ag.onclick=back;ag.hidden=false;
 if(all){n2.hidden=true}else{n2.hidden=false;n2.textContent=x.naik?`Lanjut ke level ${nl}`:`Coba lagi level ${l}`;n2.onclick=()=>{newLevel(nl);ask()}}
}

$('#bk').onclick=()=>{const cs=document.querySelector('.s.on').id;dlg(`<h2>Berhenti dulu?</h2><p>Yakin mau berhenti? Kemajuanmu tersimpan.</p><button class="btn" id="d1">Lanjut main</button> <button class="btn b2" id="d2">Berhenti</button>`);
 $('#d1').onclick=close;$('#d2').onclick=()=>{close();bt++;skip=true;cs==='lvl'?location.href=window.SN.beranda:levels()};$('#d1').focus()};
function fit(){const k=Math.min(innerWidth/1600,innerHeight/900);$('#cv').style.transform=`translate(${(innerWidth-1600*k)/2}px,${(innerHeight-900*k)/2}px) scale(${k})`;$('#rot').hidden=!(innerHeight>innerWidth);if(S&&$('#duel.on'))layout()}
addEventListener('resize',fit);
for(const k in IMG)if(k.startsWith('u_'))R.setProperty('--'+k.replace('_','-'),`url(${IMG[k]}?v=4)`);
if(RM)document.body.classList.add('rm');
if(!S||!S.n)location.replace(window.SN.masuk);
else{if(S.av)av=S.av;fit();levels()}

