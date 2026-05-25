let isMobile = window.matchMedia("(max-width: 768px)").matches;

// -------------------------- User Management --------------------------------------
// User_Management_table
$(document).ready(function () {
    let options = {
        responsive: true,
        fixedHeader: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 450,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( User Management Details ) ",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( User Management Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#User_Management_table", options);
});

 

// customers table - customers_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Customer Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management ( Customers Details)",
                        orientation: "A4",
                        // pageSize: "A3",  //for make extra large
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            // Decrease font size for compact view
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Set first column auto, others equal (*)
                            var widths = ["auto"];
                            for (var i = 1; i < columnCount; i++) {
                                widths.push("*");
                            }
                            table.widths = widths;

                            // Make all header and body text left aligned
                            doc.styles.tableHeader.alignment = "left";
                            table.body.forEach(function (row, i) {
                                row.forEach(function (cell, j) {
                                    cell.alignment = "left";
                                });
                            });
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Customer Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#customers_table", options);
});

// parties table - parties_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Parties Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management ( Parties Details)",
                        orientation: "A4",
                        // pageSize: "A3",  //for make extra large
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            // Decrease font size for compact view
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Set first column auto, others equal (*)
                            var widths = ["auto"];
                            for (var i = 1; i < columnCount; i++) {
                                widths.push("*");
                            }
                            table.widths = widths;

                            // Make all header and body text left aligned
                            doc.styles.tableHeader.alignment = "left";
                            table.body.forEach(function (row, i) {
                                row.forEach(function (cell, j) {
                                    cell.alignment = "left";
                                });
                            });
                        },
                    },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#parties_table", options);
});

 
// sales sauda table - sauda_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Sales Order Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management ( Sales Order Details)",
                        orientation: "landscape",
                        pageSize: "A3", //for make extra large
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            // Decrease font size for compact view
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Set all columns to auto → width adjusts to content/heading text
                            table.widths = new Array(columnCount).fill("auto");

                            // Make all header and body text left aligned
                            doc.styles.tableHeader.alignment = "left";
                            table.body.forEach(function (row, i) {
                                row.forEach(function (cell, j) {
                                    cell.alignment = "left";
                                });
                            });
                        },
                    },

                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Sauda Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }
    // Initialize DataTables
    let dt = new DataTable("#sauda_table", options);
});

 
 
 

// sales order table - sales_order_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Sales Order Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Sales Order Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#sales_order_table", options);
});

// Dispatch_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Dispatch Details )",
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management ( Dispatch Details )",
                        // orientation: "landscape", // ✅ Landscape mode
                        pageSize: "A4",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;
                            doc.styles.tableHeader.alignment = "left";

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Distribute columns equally to fit page width
                            var widths = new Array(columnCount).fill("*");
                            widths[0] = 30; // ✅ narrow serial column
                            table.widths = widths;

                            // Left align all cells
                            table.body.forEach(function (row) {
                                row.forEach(function (cell) {
                                    cell.alignment = "left";
                                });
                            });

                            // Optional: add some margin
                            doc.pageMargins = [20, 20, 20, 20];
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Dispatch Details )",
                    //     exportOptions: {
                    //         columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#Dispatch_table", options);
});

// stocks table - stocks_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 550,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Stock Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    // If this is the reserved_qty column, extract just the numeric value
                                    if (column === 7) {
                                        // Extract numeric value from the button text
                                        const buttonText = $(node)
                                            .find("button")
                                            .text();
                                        const numericValue =
                                            parseFloat(buttonText);
                                        return isNaN(numericValue)
                                            ? "0.000"
                                            : numericValue.toFixed(3);
                                    }

                                    const span = $(node).find(".export-value");
                                    if (span.length) {
                                        return span.text().trim();
                                    }

                                    const button = $(node).find("button");
                                    if (button.length) {
                                        return button.text().trim();
                                    }

                                    // Fallback: plain cell text
                                    return $(node).text().trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management ( Stock Report Details)",
                        orientation: "A4",
                        // pageSize: "A3",  //for make extra large
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            // Decrease font size for compact view
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Set first column auto, others equal (*)
                            var widths = ["auto"];
                            for (var i = 1; i < columnCount; i++) {
                                widths.push("*");
                            }
                            table.widths = widths;

                            // Make all header and body text left aligned
                            doc.styles.tableHeader.alignment = "left";
                            table.body.forEach(function (row, i) {
                                row.forEach(function (cell, j) {
                                    cell.alignment = "left";
                                });
                            });
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Stock Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 6, 7],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#stocks_table", options);
});

 

// stocks adjustment table - stocks__adjustment_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Stocks Adjustment Details )",
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    {
                        extend: "pdfHtml5",
                        text: "PDF",
                        title: "Inventory Management (  Stocks Adjustment Details)",
                        orientation: "A4",
                        // pageSize: "A3",  //for make extra large
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                            format: {
                                body: function (data, row, column, node) {
                                    var text = $("<div>").html(data).text();
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                        customize: function (doc) {
                            // Decrease font size for compact view
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;

                            var table = doc.content[1].table;
                            var columnCount = table.body[0].length;

                            // Set first column auto, others equal (*)
                            var widths = ["auto"];
                            for (var i = 1; i < columnCount; i++) {
                                widths.push("*");
                            }
                            table.widths = widths;

                            // Make all header and body text left aligned
                            doc.styles.tableHeader.alignment = "left";
                            table.body.forEach(function (row, i) {
                                row.forEach(function (cell, j) {
                                    cell.alignment = "left";
                                });
                            });
                        },
                    },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#stocks__adjustment_table", options);
});

 
// -------------------------- for Item Name table --------------------------------------

// item_name_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Item Name Details  )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Item Name Details  )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#item_name_table", options);
});

// warehouse_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( WareHouse Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( WareHouse Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#warehouse_table", options);
});

// gst_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( GST Settings Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( GST Settings Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#gst_table", options);
});

// item_name_price_table
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Item Price Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Item Price Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#item_name_price_table", options);
});

// -------------------------- for Item Master table --------------------------------------
$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Item Category Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                    // {
                    //     extend: "print",
                    //     text: "Print",
                    //     title: "Inventory Management ( Item Group Details )",
                    //     exportOptions: {
                    //         columns: [0, 1, 2, 3, 4, 5],
                    //     },
                    // },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#item_gruop_table", options);
});

$(document).ready(function () {
    // Initialize DataTables and store the instance in 'dt'
    let options = {
        responsive: true,
        paging: true,
        scrollCollapse: false,
        scrollX: true,
        scrollY: 530,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],

        layout: {
            top1: {
                searchPanes: {
                    viewTotal: true,
                    columns: [0, 1],
                    initCollapsed: true,
                },
            },
            topStart: {
                buttons: [
                    {
                        extend: "pageLength",
                    },
                    {
                        extend: "excel",
                        text: "Excel",
                        title: "Inventory Management ( Item Size Details )",
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7],
                            format: {
                                body: function (data, row, column, node) {
                                    // Convert HTML → plain text
                                    var text = $("<div>").html(data).text();

                                    // Multiple spaces / line-breaks ko single space bana do
                                    return text.replace(/\s+/g, " ").trim();
                                },
                            },
                        },
                    },
                ],
            },
        },
    };
    // Agar mobile nahi hai (desktop/tablet) tab hi fixedColumns add karo
    if (!isMobile) {
        options.scrollX = true;
        options.fixedColumns = {
            end: 1,
        };
    }

    // Initialize DataTables
    let dt = new DataTable("#item_master_table", options);
});
 
 

 
 
 
 

// -------------------------- for filter buttons --------------------------------------

$(document).ready(function () {
    $(".dtsp-panesContainer").css("display", "none");
});
