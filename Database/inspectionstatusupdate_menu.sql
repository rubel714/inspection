-- Menu entry for the "Inspection Status Update" page (/inspectionstatusupdate)
-- Safe to run more than once.
-- Requires the dropdown tables / t_transaction columns from dropdown_tables.sql

-- --------------------------------------------------------
-- t_menu: same parent/level as "Inspection Report Entry", placed right after it
-- --------------------------------------------------------

INSERT INTO `t_menu` (`MenuKey`, `MenuTitle`, `Url`, `ParentId`, `MenuLevel`, `SortOrder`, `MenuType`, `CreateTs`, `UpdateTs`)
SELECT 'inspectionstatusupdate', 'Inspection Status Update', '/inspectionstatusupdate', 4, 'menu_level_2', 102, 'WEB', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `t_menu` WHERE `MenuKey` = 'inspectionstatusupdate' AND `MenuType` = 'WEB');

-- --------------------------------------------------------
-- t_role_menu_map: Super Admin (RoleId 1) gets edit permission.
-- Other roles can be given access from Settings > Role to Menu Permission.
-- --------------------------------------------------------

INSERT INTO `t_role_menu_map` (`ClientId`, `BranchId`, `RoleId`, `MenuId`, `PermissionType`)
SELECT 1, 1, 1, m.`MenuId`, 2
FROM `t_menu` m
WHERE m.`MenuKey` = 'inspectionstatusupdate' AND m.`MenuType` = 'WEB'
AND NOT EXISTS (
  SELECT 1 FROM `t_role_menu_map` r
  WHERE r.`ClientId` = 1 AND r.`BranchId` = 1 AND r.`RoleId` = 1 AND r.`MenuId` = m.`MenuId`
);
