CREATE TABLE `slots`
(
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `courseId`  INT         NOT NULL,
    `day`       INT         NOT NULL CHECK (`day` BETWEEN 0 AND 4),
    `startTime` TIME        NOT NULL,
    `endTime`   TIME        NOT NULL,
    `room`      VARCHAR(50) NOT NULL,
    `type`      INT         NOT NULL CHECK (`type` BETWEEN 0 AND 2),
    FOREIGN KEY (`courseId`) REFERENCES `courses` (`id`) ON DELETE CASCADE
);

INSERT INTO `slots` (`courseId`, `day`, `startTime`, `endTime`, `room`, `type`)
VALUES (1, 0, '08:00', '10:00', 'AA333', 0),
       (1, 2, '10:00', '12:00', 'AA921', 1),
       (2, 1, '13:00', '14:00', 'BB002', 0),
       (3, 3, '09:00', '11:00', 'BB001', 1);
