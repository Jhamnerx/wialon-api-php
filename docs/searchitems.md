![](Aspose.Words.f975dae4-1a18-4cf0-b872-7908cd4314df.001.png) search_items\

search_items

Saved on 10/18/2025

Table of contents

# <a name="search_items"></a>search_items

The search_items function is used to search for items by certain properties.

svc=core/search_items&params={\
`    `"spec":{\
`        `"itemsType":"<text>",\
`        `"propName":"<text>",\
`        `"propValueMask":"<text>",\
`        `"sortType":"<text>",\
`        `"propType":"<text>",\
`        `"or_logic":<bool>\
`    `},\
`    `"force":<uint>,\
`    `"flags":<long>,\
`    `"from":<uint>,\
`    `"to":<uint>\
}

## <a name="search-parameters"></a>Parameters

| Name          | Description                                                                                                                                                                                                                                        |
| :------------ | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------- |
| spec          | Search specification.                                                                                                                                                                                                                              |
| itemsType     | Item type (see the list below).                                                                                                                                                                                                                    |
| propName      | The name of the property by the value of which you want to search (see the list of possible properties below). You can use the character                                                                                                           | .        |
| propValueMask | The property value mask. You can use the following characters: \*                                                                                                                                                                                  | , > < =. |
| sortType      | The name of the property used for sorting.                                                                                                                                                                                                         |
| propType      | Property type (see the list below).                                                                                                                                                                                                                |
| or_logic      | The flag of the OR logic for the propName parameter (see [Search by multiple properties](#search-items-ms) section).                                                                                                                               |
| force         | <p>Depending on the value:</p><p>- 0 — if such search has been done, return the result;</p><p>- 1 — start a new search.</p>                                                                                                                        |
| flags         | Flags with properties for the returned result. The value of this parameter depends on item type. Data formats of all item types and their flags are described in the [Data format](https://help.wialon.com/en/api/user-guide/data-format) section. |
| from          | The index of the first returned item. To start a new search, specify 0.                                                                                                                                                                            |
| to            | The index of the last returned item. If 0 is specified, all elements beginning from the index specified in the from parameter are returned.                                                                                                        |

## <a name="item-types"></a>Item types

Item types (itemsType parameter):

- avl_hw — hardware type;
- avl_resource — resource;
- avl_retranslator — retranslator;
- avl_unit — unit;
- avl_unit_group — unit group;
- user — user;
- avl_route — route.

## <a name="item-prop"></a>Item properties

Item properties (propName and sortType parameters):

- sys_name — item name;
- sys_id — item ID;
- sys_unique_id — unique unit ID (IMEI);
- sys_phone_number — unit phone number;
- sys_phone_number2 — unit second phone number;
- sys_user_creator — creator ID;
- rel_user_creator_name — creator name;
- sys_billing_account_guid — account ID;
- rel_billing_account_name — account name;
- rel_billing_parent_account_name — parent account name;
- rel_billing_plan_name — billing plan name;
- sys_comm_state — hardware state (1 — enabled, 0 — disabled);
- rel_hw_type_name — hardware name;
- rel_hw_type_id — hardware ID;
- sys_account_balance — account balance;
- sys_account_days — account days;
- sys_account_enable_parent — dealer rights (1 — on, 0 — off);
- sys_account_disabled — account blocked (1 — yes, 0 — no);
- rel_account_disabled_mod_time — last modification time for the sys_account_disabled properties, UNIX time;
- rel_account_units_usage — number of units in the account;
- rel_last_msg_date — last message time, UNIX time;
- rel_is_account — whether the resource is an account (1 — yes, 0 — no);
- login_date — last login time, UNIX time;
- retranslator_enabled — retranslator state (1 — started, 0 — stopped);
- rel_creation_time — creation time;
- rel_group_unit_count — the number of units in a group;
- rel_customfield_name — the name of the custom field of the unit;
- rel_customfield_value — the value of the custom field of the unit;
- rel_profilefield_name — the name of the profile field of the unit;
- rel_profilefield_value — the value of the profile field of the unit;
- rel_adminfield_name — the name of the admin field of the unit;
- rel_adminfield_value — the value of the admin field of the unit;
- rel_customfield_name — the name and value of the custom field of the unit, separated by :;
- rel_profilefield_name — the name and value of the profile field of the unit, separated by :;
- rel_adminfield_name — the name and value of the admin field of the unit, separated by :.

For more values of this parameter, see the table below.

## <a name="prop-type"></a>Property types

Property types (propType parameter):

- property — property;
- list — list;
- propitemname — subitem name (for example, geofence is a subitem of resource);
- creatortree — chain of creators (search of this type will return the list of items the chain of creators of which contains the user specified in the propValueMask parameter);
- accounttree — chain of accounts (search of this type will return the list of items the chain of accounts of which contains the account specified in the propValueMask parameter);
- customfield — custom fields;
- profilefield — unit profile;
- adminfield — administrative fields;
- servicename — services.

## <a name="subitems"></a>Subitems

If you want to search subitems, set the propitemname value for the propType parameter. Then, other parameters can have any of the following values:

| Item (itemsType parameter)       | Subitem (propName and sortType parameters) |
| :------------------------------- | :----------------------------------------- |
| avl_unit                         | unit_sensors                               |
| avl_unit                         | unit_commands                              |
| avl_unit                         | service_intervals                          |
| avl_resource                     | drivers                                    |
| avl_resource                     | driver_groups                              |
| avl_resource                     | jobs                                       |
| avl_resource                     | notifications                              |
| avl_resource                     | trailers                                   |
| avl_resource                     | trailer_groups                             |
| avl_resource                     | zones_library                              |
| avl_resource                     | reporttemplates                            |
| avl_resource                     | orders                                     |
| avl_route                        | rounds                                     |
| avl_route                        | route_schedules                            |
| avl_retranslator                 | retranslator_units                         |
| avl_unit<br>user<br>avl_resource | custom_fields                              |
| avl_unit<br>user<br>avl_resource | admin_fields                               |

## <a name="sorting-types"></a>Sorting types 

By default, direct sorting works as follows:

- any name is split into bits for sorting (symbols, digits);
- digits are sorted first, and then symbols;
- - symbol is considered a hyphen and is sorted before digits (see the [special sorting](#special));
- system supports decimal mark numbers (3.12) and floating point numbers (2e10; 5.1E-2).

The following sorting types are available:

| Type                          | Description                                                                                                                                                                  |
| :---------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Direct                        | Returns values sorted in ascending order:<br>"sortType":"<item_property>"                                                                                                    |
| Reverse                       | Returns values by sorted in descending order:<br>"sortType":"!<item_property>"                                                                                               |
| Combined                      | Returns values sorted by the first property, then in case of values equality by the second property, and so on:<br>"sortType":"<property1>,!<property2>"                     |
| <a name="special"></a>Special | According to this sorting, the - symbol is considered a negative number sign. By default, the - symbol is considered a hyphen, not a minus.<br>"sortType":"-<item_property>" |

## <a name="search-items-ms"></a>Search by multiple properties

You can search for elements by several properties at once. For example:

"itemsType":"avl_resource","propName":"rel_is_account,\*","propValueMask":"1,qwe","sortType":"sys_name","propType":"property,customfield"

The number of properties in the propName, propType and propValueMask parameters should be the same because they are calculated by three, respectively.

The AND logic is worked by default for the propName parameter. It means that the system will find all accounts (rel_is_account:1) the names of which start with foo (sys_name:"foo\*").

To enable the OR logic for the propName parameter, specify ''or_logic'':1 in request.

## <a name="comparison-operators"></a>Using comparison operators in search

In the propValueMask parameter, you can use the following comparison operators: <, >, =, >=, <=. If search criterion is a string field, the system will search for numbers only in the beginning of such value. If search criterion is number field, all value will be analysed.

### <a name="example1"></a>Example 1

"itemsType":"avl_unit","propName":"sys_name,sys_name","propValueMask":">=32,<33.5"

The search results list all units the names of which start with numbers between 32 and 33.5.

### <a name="example2"></a>Example 2

"itemsType":"avl_resource","propName":"sys_account_balance,sys_account_balance","propValueMask":">2,<=23"

The search results list all resources and accounts the balance of which is greater than 2 and less than or equal to 23.

You can also use the = operator if the field value starts with > or <.

### <a name="example3"></a>Example 3

"itemsType":"avl_unit","propName":"sys_name","propValueMask":"=>123<,=<123>"

The search results list all available units with the names >123< and <123>.

## <a name="result"></a>Returned result

{\
`    `"searchSpec": { /\* search specification \*/\
`        `"itemsType": "<text>", /\* items type \*/\
`        `"propName": "<text>", /\* property name \*/\
`        `"propValueMask": "<text>", /\* property value mask \*/\
`        `"sortType": "<text>", /\* property name for sorting \*/\
`        `"propType": "<text>" /\* property type \*/\
`    `},\
`    `"dataFlags": <uint>, /\* applied data flags \*/\
`    `"totalItemsCount": <uint>, /\* quantity of found items \*/\
`    `"indexFrom": <uint>, /\* beginning index \*/\
`    `"indexTo": <uint>, /\* ending index \*/\
`    `"items": [{...}] /\* found items \*/\
}

The format of items array depends on the item type. All formats are described in the [Data format](https://help.wialon.com/en/api/user-guide/data-format) section.

Possible error codes:

| Code | Description             |
| :--- | :---------------------- |
| 4    | Wrong input parameters. |

1 / 1
