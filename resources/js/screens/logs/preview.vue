<script type="text/ecmascript-6">
import StylesMixin from './../../mixins/entriesStyles';
import ExceptionCodePreview from './../../components/ExceptionCodePreview.vue';
import Stacktrace from './../../components/Stacktrace.vue';

export default {
    components: {
        'code-preview': ExceptionCodePreview,
        'stack-trace': Stacktrace
    },

    mixins: [
        StylesMixin,
    ],

    data(){
        return {
            entry: null,
            batch: [],
            currentTab: 'message'
        };
    },
}
</script>

<template>
    <preview-screen title="Log Details" resource="logs" :id="$route.params.id">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2>{{ truncate(slotProps.entry.content.message, 120) }}</h2>

                <div class="entry-summary-meta">
                    <span class="badge" :class="'badge-' + logLevelClass(slotProps.entry.content.level)">
                        {{ slotProps.entry.content.level }}
                    </span>
                </div>
            </div>
        </template>

        <template #after-attributes-card="slotProps">
            <div class="mt-4">
                <div class="card mt-4 overflow-hidden">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                :class="{ active: currentTab == 'message' }"
                                href="#"
                                v-on:click.prevent="currentTab = 'message'"
                                >Log Message</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                :class="{ active: currentTab == 'context' }"
                                href="#"
                                v-on:click.prevent="currentTab = 'context'"
                                >Context</a
                            >
                        </li>
                    </ul>
                    <div>
                        <!-- Log Message -->
                        <div v-show="currentTab == 'message'">
                            <copy-clipboard :data="slotProps.entry.content.message">
                                <pre class="code-bg p-4 mb-0 text-white">{{ slotProps.entry.content.message }}</pre>
                            </copy-clipboard>
                        </div>

                        <!-- Context -->
                        <div class="code-bg p-4 mb-0 text-white" v-show="currentTab == 'context'">
                            <copy-clipboard :data="slotProps.entry.content.context">
                                <vue-json-pretty :data="slotProps.entry.content.context"></vue-json-pretty>
                            </copy-clipboard>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </preview-screen>
</template>

<style scoped></style>
