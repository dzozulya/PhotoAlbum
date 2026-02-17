<?php

namespace api;

class UsersCest
{
    public function usersIndexWorks(\ApiTester $I)
    {
        $I->sendGET('/users');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContains('"items"');
    }
}