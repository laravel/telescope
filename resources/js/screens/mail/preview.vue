<script type="text/ecmascript-6">
import _ from 'lodash';

export default {
    methods: {
        /**
         * Format the given list of addresses.
         */
        formatAddresses(addresses){
            return _.chain(addresses).map((name, email) => {
                return (name ? "<" + name + "> " : '') + email;
            }).join(', ').value()
        }
    },

    data(){
        return {
            entry: null,
            batch: [],
        };
    },
}
</script>

<template>
    <preview-screen title="Mail Details" resource="mail" :id="$route.params.id">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2>{{ slotProps.entry.content.subject || slotProps.entry.content.mailable }}</h2>

                <div class="entry-summary-meta">
                    <span class="badge badge-secondary" v-if="slotProps.entry.content.queued">Queued</span>
                </div>
            </div>
        </template>

        <template #table-parameters="slotProps">
            <tr>
                <td class="table-fit text-muted">Mailable</td>
                <td>
                    {{ slotProps.entry.content.mailable }}
                </td>
            </tr>

            <tr>
                <td class="table-fit text-muted">From</td>
                <td>
                    {{ formatAddresses(slotProps.entry.content.from) }}
                </td>
            </tr>

            <tr>
                <td class="table-fit text-muted">To</td>
                <td>
                    {{ formatAddresses(slotProps.entry.content.to) }}
                </td>
            </tr>

            <tr v-if="slotProps.entry.replyTo">
                <td class="table-fit text-muted">Reply-To</td>
                <td>
                    {{ formatAddresses(slotProps.entry.content.replyTo) }}
                </td>
            </tr>

            <tr v-if="slotProps.entry.cc">
                <td class="table-fit text-muted">CC</td>
                <td>
                    {{ formatAddresses(slotProps.entry.content.cc) }}
                </td>
            </tr>

            <tr v-if="slotProps.entry.bcc">
                <td class="table-fit text-muted">BCC</td>
                <td>
                    {{ formatAddresses(slotProps.entry.content.bcc) }}
                </td>
            </tr>

            <tr>
                <td class="table-fit text-muted">Download</td>
                <td>
                    <a class="text-link" :href="Telescope.basePath + '/telescope-api/mail/' + $route.params.id + '/download'"
                        >Download .eml file</a
                    >
                </td>
            </tr>
        </template>

        <template #after-attributes-card="slotProps">
            <div class="mt-4">
                <div class="card overflow-hidden">
                    <iframe
                        :src="Telescope.basePath + '/telescope-api/mail/' + $route.params.id + '/preview'"
                        sandbox="allow-popups allow-popups-to-escape-sandbox"
                        width="100%"
                        height="400"
                    ></iframe>
                </div>
            </div>
        </template>
    </preview-screen>
</template>

<style scoped>
iframe {
    border: none;
}
</style>
