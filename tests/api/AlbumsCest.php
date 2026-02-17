<?php

namespace api;

class AlbumsCest
{
    public function albumViewHasPhotos(\ApiTester $I)
    {
        $I->sendGET('/albums/1');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContains('"photos"');
    }
}