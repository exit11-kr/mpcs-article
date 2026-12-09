<?php

namespace Mpcs\Article\Models;

use Illuminate\Database\Eloquent\Model;
use Mpcs\Core\Traits\ModelTrait;
use Mpcs\Core\Facades\Core;
use Illuminate\Support\Facades\Storage;
use Mpcs\Bootstrap5\Facades\Bootstrap5;
use Mpcs\Bootstrap5\Traits\ResponsiveImageTrait;
use Illuminate\Support\Str;

class ArticleFile extends Model
{
    use ModelTrait, ResponsiveImageTrait {
        ResponsiveImageTrait::getImageFileUrlAttribute as responsiveImageFileUrl;
        ResponsiveImageTrait::getThumbImageUrlAttribute as responsiveThumbImageUrl;
        ResponsiveImageTrait::getSmallImageUrlAttribute as responsiveSmallImageUrl;
        ResponsiveImageTrait::getMediumImageUrlAttribute as responsiveMediumImageUrl;
        ResponsiveImageTrait::getLargeImageUrlAttribute as responsiveLargeImageUrl;
    }

    protected $table = 'article_files';
    protected $guarded = ['id'];
    protected static $m_params = [
        'default_load_relations' => [],
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
    ];

    protected $appends = [
        'file_url',
        'is_image_type',
        'thumb_image_url',
        'small_image_url',
        'medium_image_url',
        'large_image_url',
        'image_aspect_ratio',
    ];

    private $rootDir;
    private $imageRootDir;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->rootDir = 'article_files';
        $this->imageRootDir = 'article_files';
    }


    /**
     * boot
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::setMemberParams(self::$m_params);
    }


    /**
     * article
     *
     * @return void
     */
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    public function getSizeAttribute($value)
    {
        return Bootstrap5::formatSizeUnits($value);
    }

    /**
     * getDownloadCountAttribute
     *
     * @return void
     */
    public function getDownloadCountAttribute()
    {
        return number_format($this->attributes['download_count'] ?? 0);
    }

    /**
     * getUploadDiskAttribute
     *
     * @return void
     */
    public function getUploadDiskAttribute()
    {
        return Storage::disk('upload');
    }

    /**
     * getRootDirAttribute
     *
     * @return void
     */
    public function getRootDirAttribute()
    {
        return $this->rootDir;
    }

    /**
     * getDirPathAttribute
     *
     * @return void
     */
    public function getDirPathAttribute()
    {
        return $this->root_dir;
    }

    /**
     * getFileUrlAttribute
     *
     * @return void
     */
    public function getFileUrlAttribute()
    {
        // 설정(mpcsarticle.file.use_download_route)이 켜진 앱은 다운로드 라우트로 제공(첨부 폴더 직접 접근 차단 대응)
        if ($this->useDownloadRoute()) {
            // 이미지는 미리보기(화면 표시), 그 외는 내려받기
            return $this->is_image_type ? $this->viewRouteUrl() : $this->downloadRouteUrl();
        }

        return $this->upload_disk->url($this->dir_path . "/" . $this->name);
    }

    /**
     * 다운로드 라우트 사용 여부(첨부 폴더 직접 접근 차단 앱)
     */
    protected function useDownloadRoute(): bool
    {
        return config('mpcsarticle.file.use_download_route') && $this->id;
    }

    protected function downloadRouteUrl(array $query = []): string
    {
        return route(Core::getRouteNamePrefix('api') . 'article_files.download', ['article_file' => $this->id] + $query);
    }

    /**
     * 이미지 화면 표시 주소(내려받지 않음), size: thumb·small·medium·large
     */
    protected function viewRouteUrl(?string $size = null): string
    {
        return $this->downloadRouteUrl(array_filter(['inline' => 1, 'size' => $size]));
    }

    // 다운로드 라우트 사용 시 이미지·썸네일 주소도 라우트로 제공(첨부 폴더 직접 주소는 웹서버에서 403)
    public function getImageFileUrlAttribute()
    {
        return $this->useDownloadRoute() && $this->is_image_type ? $this->viewRouteUrl() : $this->responsiveImageFileUrl();
    }

    public function getThumbImageUrlAttribute()
    {
        return $this->useDownloadRoute() && $this->is_image_type ? $this->viewRouteUrl('thumb') : $this->responsiveThumbImageUrl();
    }

    public function getSmallImageUrlAttribute()
    {
        return $this->useDownloadRoute() && $this->is_image_type ? $this->viewRouteUrl('small') : $this->responsiveSmallImageUrl();
    }

    public function getMediumImageUrlAttribute()
    {
        return $this->useDownloadRoute() && $this->is_image_type ? $this->viewRouteUrl('medium') : $this->responsiveMediumImageUrl();
    }

    public function getLargeImageUrlAttribute()
    {
        return $this->useDownloadRoute() && $this->is_image_type ? $this->viewRouteUrl('large') : $this->responsiveLargeImageUrl();
    }

    /**
     * getFilePathAttribute
     *
     * @return void
     */
    public function getFilePathAttribute()
    {
        return $this->dir_path . DIRECTORY_SEPARATOR . $this->name;
    }

    /**
     * getFileFullPathAttribute
     *
     * @return void
     */
    public function getFileFullPathAttribute()
    {
        return $this->upload_disk->path($this->file_path);
    }

    /**
     * getIsImageTypeAttribute
     *
     * @return void
     */
    public function getIsImageTypeAttribute()
    {

        return Str::startsWith($this->attributes['mime'], 'image');;
    }

    /**
     * responsiveImagable
     *
     * @return void
     */
    public function responsiveImagable()
    {
        return $this->getIsImageTypeAttribute() ? $this->attributes['name'] : null;
    }
}
