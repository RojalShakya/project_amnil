<?php
namespace App\Domains\Article\Dto\Request;

use Spatie\LaravelData\Data;

class BrowseArticleRequest extends Data{

    public function __construct(
        public ?string $search = null,
        public $page = 1,
        public $perPage = 10,
        public $orderBy = 'id',
        public $orderDirection = 'desc'
    ){}


}
