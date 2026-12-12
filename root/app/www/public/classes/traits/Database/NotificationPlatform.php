<?php

/*
----------------------------------
 ------  Created: 090224   ------
 ------  Austin Best	   ------
----------------------------------
*/

trait NotificationPlatform
{
    public function getNotificationPlatforms()
    {
        if ($this->notificationPlatformTable) {
            return $this->notificationPlatformTable;
        }

        $notificationPlatformTable = [];

        $q = "SELECT *
              FROM " . NOTIFICATION_PLATFORM_TABLE;
        $r = $this->mysqli_query($q);
        while ($row = $this->mysqli_fetchAssoc($r)) {
            if ((int) $row['id'] === NotificationPlatforms::TELEGRAM) {
                $parameters = json_decode($row['parameters'], true);

                if (is_array($parameters)) {
                    $parameters['messageThreadId'] ??= [
                        'label'       => 'Message thread id',
                        'description' => 'Optional Telegram forum topic ID. Leave empty to send messages to the main chat.',
                        'type'        => 'text',
                    ];
                    $parameters['messageThreadId']['required'] ??= false;
                    $row['parameters'] = json_encode($parameters);
                }
            }

            $notificationPlatformTable[$row['id']] = $row;
        }

        $this->notificationPlatformTable = $notificationPlatformTable;
        return $notificationPlatformTable;
    }
}
