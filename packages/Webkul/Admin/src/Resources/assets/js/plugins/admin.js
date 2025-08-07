export default {
    install(app) {
        app.config.globalProperties.$admin = {
            /**
             * Generates a formatted price.
             *
             * @param {number} price - The price value to be formatted.
             * @returns {string} - The formatted price string.
             */
            formatPrice: (price) => {
                let locale = document.querySelector('meta[http-equiv="content-language"]').content;

                locale = locale.replace(/([a-z]{2})_([A-Z]{2})/g, '$1-$2');

                const currency = JSON.parse(document.querySelector('meta[name="currency"]').content);

                const symbol = currency.symbol !== '' ? currency.symbol : currency.code;

                if (! currency.currency_position) {
                    return new Intl.NumberFormat(locale, {
                        style: "currency",
                        currency: currency.code,
                    }).format(price);
                }

                const formatter = new Intl.NumberFormat(locale, {
                    style: 'currency',
                    currency: currency.code,
                    minimumFractionDigits: currency.decimal ?? 2
                });

                const formattedCurrency = formatter.formatToParts(price)
                    .map(part => {
                        switch (part.type) {
                            case 'currency':
                                return '';

                            case 'group':
                                return currency.group_separator === ''
                                    ? part.value
                                    : currency.group_separator;

                            case 'decimal':
                                return currency.decimal_separator === ''
                                    ? part.value
                                    : currency.decimal_separator;

                            default:
                                return part.value;
                        }
                    })
                    .join('');

                switch (currency.currency_position) {
                    case 'left':
                        return symbol + formattedCurrency;

                    case 'left_with_space':
                        return symbol + ' ' + formattedCurrency;

                    case 'right':
                        return formattedCurrency + symbol;

                    case 'right_with_space':
                        return formattedCurrency + ' ' + symbol;

                    default:
                        return formattedCurrency;
                }
            },

            /**
             * Generates a formatted date.
             *
             * @param {string} dateString - The date value to be formatted.
             * @param {string} format - The format to be used for formatting the date.
             * @returns {string} - The formatted date string.
             */
            // formatDate: (dateString, format) => {
            //     const date = new Date(dateString);

            //     const formatters = {
            //         d: date.getUTCDate(),
            //         DD: date.getUTCDate().toString().padStart(2, '0'),
            //         M: date.getUTCMonth() + 1,
            //         MM: (date.getUTCMonth() + 1).toString().padStart(2, '0'),
            //         MMM: date.toLocaleString('en-US', { month: 'short' }),
            //         MMMM: date.toLocaleString('en-US', { month: 'long' }),
            //         yy: date.getUTCFullYear().toString().slice(-2),
            //         yyyy: date.getUTCFullYear(),
            //         H: date.getUTCHours(),
            //         HH: date.getUTCHours().toString().padStart(2, '0'),
            //         h: (date.getUTCHours() % 12 || 12),
            //         hh: (date.getUTCHours() % 12 || 12).toString().padStart(2, '0'),
            //         m: date.getUTCMinutes(),
            //         mm: date.getUTCMinutes().toString().padStart(2, '0'),
            //         A: date.getUTCHours() < 12 ? 'AM' : 'PM'
            //     };

            //     return format.replace(/\b(?:d|DD|M|MM|MMM|MMMM|yy|yyyy|H|HH|h|hh|m|mm|A)\b/g, match => formatters[match]);
            // }

            formatDate: (dateString, format = 'd M Y h:iA') => {
    const date = new Date(dateString);
    
    const formatters = {
        // Day
        d: date.getDate(), // Day of month (no leading zero)
        DD: String(date.getDate()).padStart(2, '0'), // Day with leading zero
        
        // Month
        M: date.getMonth() + 1, // Month number (no leading zero)
        MM: String(date.getMonth() + 1).padStart(2, '0'), // Month with leading zero
        MMM: date.toLocaleString('en-US', { month: 'short' }), // Short month name
        MMMM: date.toLocaleString('en-US', { month: 'long' }), // Full month name
        
        // Year
        yy: String(date.getFullYear()).slice(-2), // 2-digit year
        yyyy: date.getFullYear(), // 4-digit year
        
        // Hours
        H: date.getHours(), // 24-hour (no leading zero)
        HH: String(date.getHours()).padStart(2, '0'), // 24-hour (leading zero)
        h: date.getHours() % 12 || 12, // 12-hour (no leading zero)
        hh: String(date.getHours() % 12 || 12).padStart(2, '0'), // 12-hour (leading zero)
        
        // Minutes
        m: date.getMinutes(), // Minutes (no leading zero)
        mm: String(date.getMinutes()).padStart(2, '0'), // Minutes (leading zero)
        
        // AM/PM
        A: date.getHours() < 12 ? 'AM' : 'PM'
    };

    return format.replace(/\b(d|DD|M|MM|MMM|MMMM|yy|yyyy|H|HH|h|hh|m|mm|A)\b/g, 
        match => formatters[match]);
},
    formatLabelDate(dateString) {
        if (!dateString) return null;

        const cleanedString = dateString.replaceAll('<br>', ' ');

        const date = new Date(cleanedString);

        if (isNaN(date.getTime())) {
            return cleanedString; 
        }

        const options = {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
        };

        return date.toLocaleString('en-US', options);
    }
        };
    },
};
