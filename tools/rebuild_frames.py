import numpy as np, sys, os
from PIL import Image
from scipy import ndimage as ndi

SRC='public/img/game/'

# (nama, tipe, slice)  tipe: 'A' = 9-slice 4 sisi, 'H' = hanya kiri-kanan
CFG=[('u_card','A',110),('u_parch','S',64),('u_frame','S',92),
     ('u_btn','H',115),('u_bar_navy','H',125),('u_pill','H',100),
     ('u_pill_glow','H',95),('u_pill_cream','H',95),
     ('u_seg_gold','H',26),('u_seg_navy','H',26),('u_seg_cream','H',26)]

def med(a,axis):  # median per baris/kolom, dihitung terhadap RGBA (alpha ditimbang)
    return np.median(a,axis=axis)

def smooth_alpha(rgba, ss=4, sigma=1.5):
    """Haluskan kontur alpha (anti-alias) dan isi warna tepi dari piksel solid terdekat."""
    a=rgba[...,3].astype(np.float32)/255
    h,w=a.shape
    big=np.array(Image.fromarray((a*255).astype(np.uint8)).resize((w*ss,h*ss),Image.BICUBIC),dtype=np.float32)/255
    big=ndi.gaussian_filter(big,sigma)
    t=np.clip((big-0.5)/0.28+0.5,0,1); t=t*t*(3-2*t)           # smoothstep di sekitar 0.5
    na=np.array(Image.fromarray((t*255).astype(np.uint8)).resize((w,h),Image.BOX),dtype=np.float32)/255
    # jangan menambah alpha di area yang aslinya transparan penuh jauh dari tepi, & jaga interior 255
    solid=rgba[...,3]>=250
    dist,(iy,ix)=ndi.distance_transform_edt(~solid,return_indices=True)
    rgb=rgba[...,:3][iy,ix]                                       # warna tepi = warna solid terdekat
    out=np.dstack([rgb,(na*255).round().astype(np.uint8)])
    out[solid & (na>0.999)]=rgba[solid & (na>0.999)]
    out[...,3]=np.where(rgba[...,3]>=250, np.maximum(out[...,3],0), out[...,3])
    return out

def rebuild(name,kind,s):
    im=np.array(Image.open(SRC+name+'.webp').convert('RGBA')).astype(np.float32)
    H,W=im.shape[:2]; o=im.copy()
    if kind=='S':
        pass
    elif kind=='A':
        # tepi: profil seragam per baris/kolom (median sepanjang sisi)
        top=med(im[0:s, s:W-s],1);        o[0:s, s:W-s]=top[:,None,:]
        bot=med(im[H-s:H, s:W-s],1);      o[H-s:H, s:W-s]=bot[:,None,:]
        lef=med(im[s:H-s, 0:s],0);        o[s:H-s, 0:s]=lef[None,:,:]
        rig=med(im[s:H-s, W-s:W],0);      o[s:H-s, W-s:W]=rig[None,:,:]
        # tengah: warna rata
        ctr=im[s:H-s, s:W-s]
        if ctr[...,3].mean()>200: o[s:H-s,s:W-s]=np.median(ctr.reshape(-1,4),axis=0)
        # sambungan sudut -> tepi: ramp 18px supaya tidak ada loncatan warna di batas potongan
        R=18
        for k in range(R):
            t=(k+1)/(R+1)   # 0->1 mendekati batas
            # sudut kiri-atas & kiri-bawah, bagian kanan sudut (x<s) menuju profil top/bot
            for (ys,ye,prof) in ((0,s,top),(H-s,H,bot)):
                x=s-R+k; o[ys:ye,x]=im[ys:ye,x]*(1-t)+prof*t
                x=W-s+R-1-k; o[ys:ye,x]=im[ys:ye,x]*(1-t)+prof*t
            for (xs,xe,prof) in ((0,s,lef),(W-s,W,rig)):
                y=s-R+k; o[y,xs:xe]=im[y,xs:xe]*(1-t)+prof*t
                y=H-s+R-1-k; o[y,xs:xe]=im[y,xs:xe]*(1-t)+prof*t
    else:
        ctr=im[:, s:W-s]
        prof=med(ctr,1); o[:, s:W-s]=prof[:,None,:]
        R=min(14,s//2)
        for k in range(R):
            t=(k+1)/(R+1)
            x=s-R+k; o[:,x]=im[:,x]*(1-t)+prof*t
            x=W-s+R-1-k; o[:,x]=im[:,x]*(1-t)+prof*t
    o=np.clip(o.round(),0,255).astype(np.uint8)
    o=smooth_alpha(o)
    return o

if __name__=='__main__':
    os.makedirs('out',exist_ok=True)  # hasil ke ./out, lalu salin ke public/img/game/
    only=sys.argv[1:] 
    for n,k,s in CFG:
        if only and n not in only: continue
        r=rebuild(n,k,s)
        Image.fromarray(r,'RGBA').save(f'out/{n}.webp',lossless=True,quality=100,method=6,exact=True)
        print(n,r.shape,os.path.getsize(f'out/{n}.webp'))
