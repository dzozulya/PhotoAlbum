<?php

namespace app\mappers;


use app\dto\AlbumDetailDto;
use app\dto\AlbumListItemDto;
use app\models\Album;



final class AlbumMapper
{
    public function toListItem(Album $album): AlbumListItemDto
    {
        return new AlbumListItemDto(
            (int)$album->id,
            (string)$album->title,
        );
    }

    public function toDetail(Album $album): AlbumDetailDto
    {
        $photos = [];
        foreach ($album->photos as $p) {
            $photos[] = [
                'id' => (int)$p->id,
                'album_id' => (int)$p->album_id,
                'title' => (string)$p->title,
                'url' => $p->generateUrl(),
            ];
        }

        return new AlbumDetailDto(
            (int)$album->id,
            $album->user?->first_name,
            $album->user?->last_name,
            $photos
        );
    }
}
