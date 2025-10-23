![](Aspose.Words.38bffa78-02f6-4281-a2ed-ef4bd0ef26eb.001.png) search_item\

search_item

Saved on 10/18/2025

Table of contents

# <a name="search_item"></a>search_item

The **search_item** function is used to find an item with a certain ID.

svc=core/search_item&params={"id":<long>,\
`                 `"flags":<long>}

## <a name="search_item-parameters"></a>Parameters

| Name  | Description                                                                                                                                                                                                                                                |
| :---- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| id    | Item ID.                                                                                                                                                                                                                                                   |
| flags | Flags with properties for the returned result. The value of this parameter depends on the item type. The data formats of all item types and their flags are described in the [**format**](https://help.wialon.com/en/api/user-guide/data-format) section.  |

## <a name="search_item-returnedresult"></a>Returned result

{\
`    `"item":{ /\* found item \*/\
... \
`    `},\
`    `"flags":<uint> /\* applied flags with properties \*/\
}

The format of the **item** parameter depends on the item type. All formats are described in the [format](https://help.wialon.com/en/api/user-guide/data-format) section.

Possible error codes:

| Code | Description                                                                                                                                                |
| :--- | :--------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 7    | <p>One of the following:</p><p>- failed to get the current user;</p><p>- failed to find the item with the certain ID;</p><p>- the item is not active. </p> |
| 6    | No session.                                                                                                                                                |

1 / 1
