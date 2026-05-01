<?php

namespace App\Controllers;

use App\Models\BeritaModel;

class ArticleController extends BaseController
{
    public function searchArticles()
    {
        $query = $this->request->getGet('query');
        $beritaModel = new BeritaModel();
        
        if ($query) {
            $berita = $beritaModel
                ->like('judul', $query)
                ->limit(3)
                ->findAll();
            
            if (empty($berita)) {
                return '<div class="h-[240px] w-full md:h-[320px]"><div class="h-full w-full rounded-lg bg-muted/75"><div class="flex h-full w-full items-center justify-center"><div class="flex flex-col items-center justify-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-template h-8 w-8 text-muted-foreground/50"><rect width="18" height="7" x="3" y="3" rx="1"></rect><rect width="9" height="7" x="3" y="14" rx="1"></rect><rect width="5" height="7" x="16" y="14" rx="1"></rect></svg><p class="text-sm font-medium text-card-foreground md:text-base">Artikel tidak tersedia</p></div></div></div></div>';
            }
        } else {
            $berita = $beritaModel
                ->orderBy('created_at', 'DESC')
                ->limit(3)
                ->findAll();
        }
        
        $data = [
            'berita' => $berita,
        ];
        
        return view('partials/articles_search', $data);
    }
}
