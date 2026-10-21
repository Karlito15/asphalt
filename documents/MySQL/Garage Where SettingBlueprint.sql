## Join Blueprint
SELECT
`setting_brand`.`name` AS `Brand`,
`garage_app`.`model` AS `Model`,
`setting_blueprint_id` AS `BlueprintID`
FROM `garage_app`
INNER JOIN `setting_blueprint` ON `setting_blueprint`.`id` = `garage_app`.`setting_blueprint_id`
INNER JOIN `setting_brand` ON `setting_brand`.`id` = `garage_app`.`setting_brand_id`
WHERE `setting_blueprint`.`id` = 62
ORDER BY `setting_brand`.`name` ASC, `garage_app`.`model` ASC
;